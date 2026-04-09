<?php
if (!(isset($_SESSION['loggedinad']) && $_SESSION['loggedinad'] === true)) {
    header('Location: loginad.php');
    exit();
}

$conn = Database::connection();

if (!$conn instanceof mysqli) {
    http_response_code(500);
    echo 'Database connection error.';
    exit();
}

function ensureImportSchema(mysqli $conn): void
{
    try { $conn->query("ALTER TABLE phieunhap ADD COLUMN trangthai TINYINT NOT NULL DEFAULT 1"); } catch (Throwable $e) {}
    try { $conn->query("ALTER TABLE phieunhap ADD COLUMN ngayhoanthanh TIMESTAMP NULL DEFAULT NULL"); } catch (Throwable $e) {}
}

function getAdminIdByUsername(mysqli $conn, string $username): int
{
    $stmt = $conn->prepare('SELECT id FROM taikhoan WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    $stmt->close();
    return $row ? (int) $row['id'] : 0;
}

ensureImportSchema($conn);

$adminId = getAdminIdByUsername($conn, (string) ($_SESSION['usernamead'] ?? ''));
if ($adminId <= 0) {
    header('Location: loginad.php');
    exit();
}

$importId = isset($_GET['id']) ? (int) $_GET['id'] : (isset($_POST['import_id']) ? (int) $_POST['import_id'] : 0);
$isEdit = $importId > 0;
$errorMessage = '';

$importHeader = [
    'id' => 0,
    'ghichu' => '',
    'trangthai' => 0,
];
$importItems = [];

if ($isEdit) {
    $stmt = $conn->prepare('SELECT id, ghichu, trangthai FROM phieunhap WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $importId);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    $stmt->close();

    if (!$row) {
        header('Location: import-management.php?error=not_found');
        exit();
    }

    $importHeader = [
        'id' => (int) $row['id'],
        'ghichu' => (string) ($row['ghichu'] ?? ''),
        'trangthai' => (int) $row['trangthai'],
    ];

    $stmt = $conn->prepare(
        'SELECT idtranh, soluong, gianhap
         FROM ctphieunhap
         WHERE idphieunhap = ?
         ORDER BY idtranh ASC'
    );
    $stmt->bind_param('i', $importId);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($res && $item = $res->fetch_assoc()) {
        $importItems[] = [
            'idtranh' => (int) $item['idtranh'],
            'soluong' => (int) $item['soluong'],
            'gianhap' => (float) $item['gianhap'],
        ];
    }
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_draft'])) {
    $note = trim((string) ($_POST['note'] ?? ''));
    $ids = isset($_POST['products']) && is_array($_POST['products']) ? $_POST['products'] : [];
    $qtys = isset($_POST['quantities']) && is_array($_POST['quantities']) ? $_POST['quantities'] : [];
    $prices = isset($_POST['prices']) && is_array($_POST['prices']) ? $_POST['prices'] : [];
    $postImportId = isset($_POST['import_id']) ? (int) $_POST['import_id'] : 0;

    $rows = [];
    $total = 0.0;

    $count = max(count($ids), count($qtys), count($prices));
    for ($i = 0; $i < $count; $i++) {
        $pid = isset($ids[$i]) ? (int) $ids[$i] : 0;
        $qty = isset($qtys[$i]) ? (int) $qtys[$i] : 0;
        $price = isset($prices[$i]) ? (float) $prices[$i] : 0.0;
        if ($pid > 0 && $qty > 0 && $price > 0) {
            $rows[] = [
                'idtranh' => $pid,
                'soluong' => $qty,
                'gianhap' => $price,
            ];
            $total += $qty * $price;
        }
    }

    if (empty($rows)) {
        $errorMessage = 'Vui l&#242;ng th&#234;m &#237;t nh&#7845;t 1 d&#242;ng s&#7843;n ph&#7849;m h&#7907;p l&#7879;.';
    } else {
        $conn->begin_transaction();
        try {
            if ($postImportId > 0) {
                $stmt = $conn->prepare('SELECT trangthai FROM phieunhap WHERE id = ? FOR UPDATE');
                $stmt->bind_param('i', $postImportId);
                $stmt->execute();
                $res = $stmt->get_result();
                $locked = $res ? $res->fetch_assoc() : null;
                $stmt->close();

                if (!$locked) {
                    throw new RuntimeException('Phi&#7871;u nh&#7853;p kh&#244;ng t&#7891;n t&#7841;i.');
                }
                if ((int) $locked['trangthai'] !== 0) {
                    throw new RuntimeException('Phi&#7871;u nh&#7853;p &#273;&#227; ho&#224;n th&#224;nh, kh&#244;ng th&#7875; s&#7917;a.');
                }

                $stmt = $conn->prepare('UPDATE phieunhap SET id_admin = ?, ghichu = ?, tongtien = ? WHERE id = ?');
                $stmt->bind_param('isdi', $adminId, $note, $total, $postImportId);
                $stmt->execute();
                $stmt->close();

                $stmt = $conn->prepare('DELETE FROM ctphieunhap WHERE idphieunhap = ?');
                $stmt->bind_param('i', $postImportId);
                $stmt->execute();
                $stmt->close();

                $importId = $postImportId;
            } else {
                $trangthaiNhaps = 0;
                $stmt = $conn->prepare('INSERT INTO phieunhap (id_admin, tongtien, ghichu, trangthai) VALUES (?, ?, ?, ?)');
                $stmt->bind_param('idsi', $adminId, $total, $note, $trangthaiNhaps);
                $stmt->execute();
                $importId = (int) $conn->insert_id;
                $stmt->close();
            }

            $stmt = $conn->prepare('INSERT INTO ctphieunhap (idphieunhap, idtranh, soluong, gianhap) VALUES (?, ?, ?, ?)');
            foreach ($rows as $row) {
                $pid = (int) $row['idtranh'];
                $qty = (int) $row['soluong'];
                $price = (float) $row['gianhap'];
                $stmt->bind_param('iiid', $importId, $pid, $qty, $price);
                $stmt->execute();
            }
            $stmt->close();

            $conn->commit();
            header('Location: import-management.php?saved=1');
            exit();
        } catch (Throwable $e) {
            $conn->rollback();
            $errorMessage = 'Kh&#244;ng th&#7875; l&#432;u phi&#7871;u nh&#7853;p. Vui l&#242;ng th&#7917; l&#7841;i.';
        }
    }
}

$productRows = $conn->query('SELECT id, ten FROM tranh ORDER BY ten ASC');
if (!$importItems) {
    $importItems[] = ['idtranh' => 0, 'soluong' => 1, 'gianhap' => 1000];
}
$isCompleted = (int) $importHeader['trangthai'] === 1;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phi&#7871;u nh&#7853;p kho</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="../assets/css/admin-styles.css?v=20260331">
    <link rel="stylesheet" href="../assets/css/admin-ui.css?v=20260331">
    <style>
        .import-form-card {
            background: #ffffff;
            border: 1px solid #e1e8f6;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(26, 65, 133, 0.08);
            padding: 20px;
            max-width: 980px;
        }
        .import-title {
            color: #1A4185;
            margin: 0 0 14px;
            font-size: 28px;
        }
        .status-note {
            margin-bottom: 12px;
            font-weight: 700;
        }
        .status-draft { color: #b45309; }
        .status-done { color: #15803d; }
        .form-group { margin-bottom: 14px; }
        .form-group label {
            display: block;
            color: #1A4185;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .form-group input {
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #d6def0;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 14px;
        }
        .items-label {
            color: #1A4185;
            font-weight: 700;
            margin: 12px 0;
        }
        #product-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .row-item {
            display: grid;
            grid-template-columns: 1.6fr 0.8fr 1fr auto;
            gap: 10px;
            align-items: center;
        }
        .row-item select,
        .row-item input {
            border: 1px solid #d6def0;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 14px;
            box-sizing: border-box;
            width: 100%;
        }
        .btn-add-row,
        .btn-remove {
            min-width: 42px;
            height: 40px;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 22px;
            cursor: pointer;
        }
        .btn-add-row { background: #2e9b57; }
        .btn-remove { background: #d10024; }
        .form-actions {
            margin-top: 16px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn-save, .btn-back {
            border: none;
            border-radius: 10px;
            padding: 11px 18px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-save { background: #1A4185; color: #fff; }
        .btn-back { background: #6b7280; color: #fff; }
        .error-box {
            margin-bottom: 12px;
            background: #fff1f2;
            color: #b91c1c;
            border: 1px solid #fecdd3;
            padding: 10px;
            border-radius: 8px;
            font-weight: 700;
        }
        @media (max-width: 900px) {
            .row-item { grid-template-columns: 1fr; }
            .btn-add-row, .btn-remove { width: 100%; }
        }
    </style>
</head>
<body>
<div class="page-container">
    <header class="admin-header">
        <div class="container">
            <a href="./index.php"><img style="width:200px;height:100px;" src="../assets/img/logo.png" alt="logo"></a>
            <nav>
                <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
                <ul>
                    <li><a class="<?php echo ($currentPage === 'index.php') ? 'active' : ''; ?>" href="./index.php">Trang ch&#7911;</a></li>
                    <li><a class="<?php echo in_array($currentPage, ['user-management.php','add-user.php','edit-user.php']) ? 'active' : ''; ?>" href="./user-management.php">Ng&#432;&#7901;i d&#249;ng</a></li>
                    <li><a class="<?php echo in_array($currentPage, ['order-management.php','detail-order.php','detail-invoice.php','Change_order_status.php','customer-invoices.php']) ? 'active' : ''; ?>" href="./order-management.php">&#272;&#417;n h&#224;ng</a></li>
                    <li><a class="<?php echo in_array($currentPage, ['product-management.php','add-product.php','edit-product.php']) ? 'active' : ''; ?>" href="./product-management.php">S&#7843;n ph&#7849;m</a></li>
                    <li><a class="<?php echo ($currentPage === 'category-management.php') ? 'active' : ''; ?>" href="./category-management.php">Danh m&#7909;c</a></li>
                    <li><a class="<?php echo ($currentPage === 'inventory-report.php') ? 'active' : ''; ?>" href="./inventory-report.php">T&#7891;n kho</a></li>
                    <li><a class="<?php echo ($currentPage === 'business_performance.php') ? 'active' : ''; ?>" href="./business_performance.php">Th&#7889;ng k&#234;</a></li>
                    <li><a class="<?php echo in_array($currentPage, ['import-management.php','add-import.php','detail-import.php']) ? 'active' : ''; ?>" href="./import-management.php">Nh&#7853;p h&#224;ng</a></li>
                </ul>
            </nav>
            <div class="user-info">
                <div class="user-icon"><i data-lucide="user-circle"></i></div>
                <span class="admin-name">Admin: <?php echo htmlspecialchars((string) $_SESSION['usernamead']); ?></span>
                <a href="./logoutad.php" class="logout">&#272;&#259;ng xu&#7845;t</a>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="admin-panel">
                <div class="admin-sidebar">
                    <h2>Qu&#7843;n l&#253; kho</h2>
                    <ul>
                        <li><a href="./import-management.php">Phi&#7871;u nh&#7853;p kho</a></li>
                        <li><a class="active" href="./add-import.php">T&#7841;o / S&#7917;a phi&#7871;u nh&#7853;p</a></li>
                    </ul>
                </div>

                <div class="admin-content">
                    <div class="import-form-card">
                        <h2 class="import-title"><?php echo $isEdit ? 'S&#7917;a phi&#7871;u nh&#7853;p kho' : 'T&#7841;o phi&#7871;u nh&#7853;p kho'; ?></h2>
                        <div class="status-note <?php echo $isCompleted ? 'status-done' : 'status-draft'; ?>">
                            Tr&#7841;ng th&#225;i:
                            <?php echo $isCompleted ? '&#272;&#227; ho&#224;n th&#224;nh' : 'Nh&#225;p (ch&#432;a ho&#224;n th&#224;nh)'; ?>
                        </div>

                        <?php if ($errorMessage !== ''): ?>
                            <div class="error-box"><?php echo $errorMessage; ?></div>
                        <?php endif; ?>

                        <?php if ($isCompleted): ?>
                            <div class="error-box" style="background:#ecfdf5;color:#166534;border-color:#bbf7d0;">
                                Phi&#7871;u nh&#7853;p n&#224;y &#273;&#227; ho&#224;n th&#224;nh n&#234;n kh&#244;ng th&#7875; s&#7917;a.
                            </div>
                            <div class="form-actions">
                                <a href="detail-import.php?id=<?php echo (int) $importHeader['id']; ?>" class="btn-save">Xem chi ti&#7871;t</a>
                                <a href="import-management.php" class="btn-back">Quay l&#7841;i</a>
                            </div>
                        <?php else: ?>
                            <form method="post" action="" id="import-form">
                                <input type="hidden" name="import_id" value="<?php echo (int) $importHeader['id']; ?>">
                                <input type="hidden" name="save_draft" value="1">

                                <div class="form-group">
                                    <label>Ghi ch&#250;</label>
                                    <input type="text" name="note" value="<?php echo htmlspecialchars((string) $importHeader['ghichu']); ?>" placeholder="Nh&#7853;p ghi ch&#250; cho phi&#7871;u nh&#7853;p">
                                </div>

                                <div class="items-label">Danh s&#225;ch s&#7843;n ph&#7849;m nh&#7853;p</div>
                                <div id="product-list">
                                    <?php foreach ($importItems as $item): ?>
                                        <div class="row-item">
                                            <select name="products[]" required>
                                                <option value="">Ch&#7885;n s&#7843;n ph&#7849;m</option>
                                                <?php if ($productRows): ?>
                                                    <?php mysqli_data_seek($productRows, 0); ?>
                                                    <?php while ($product = $productRows->fetch_assoc()): ?>
                                                        <option value="<?php echo (int) $product['id']; ?>" <?php echo ((int) $item['idtranh'] === (int) $product['id']) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars((string) $product['ten']); ?>
                                                        </option>
                                                    <?php endwhile; ?>
                                                <?php endif; ?>
                                            </select>
                                            <input type="number" name="quantities[]" min="1" step="1" required value="<?php echo (int) $item['soluong']; ?>" placeholder="S&#7889; l&#432;&#7907;ng">
                                            <input type="number" name="prices[]" min="0.01" step="0.01" required value="<?php echo (float) $item['gianhap']; ?>" placeholder="Gi&#225; nh&#7853;p">
                                            <button type="button" class="<?php echo ($item === reset($importItems)) ? 'btn-add-row' : 'btn-remove'; ?>">
                                                <?php echo ($item === reset($importItems)) ? '+' : '-'; ?>
                                            </button>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="form-actions">
                                    <button type="submit" class="btn-save">L&#432;u nh&#225;p phi&#7871;u nh&#7853;p</button>
                                    <a href="import-management.php" class="btn-back">Quay l&#7841;i</a>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    lucide.createIcons();

    $(document).ready(function () {
        $(document).on('click', '.btn-add-row', function () {
            var row = $(this).closest('.row-item').clone();
            row.find('input').val('');
            row.find('select').prop('selectedIndex', 0);
            row.find('.btn-add-row').removeClass('btn-add-row').addClass('btn-remove').text('-');
            $('#product-list').append(row);
        });

        $(document).on('click', '.btn-remove', function () {
            if ($('#product-list .row-item').length === 1) {
                return;
            }
            $(this).closest('.row-item').remove();
        });

        $('#import-form').on('submit', function () {
            var ok = true;
            $('#product-list .row-item').each(function () {
                var qty = Number($(this).find('input[name="quantities[]"]').val() || 0);
                var price = Number($(this).find('input[name="prices[]"]').val() || 0);
                if (qty <= 0 || price <= 0) {
                    ok = false;
                }
            });
            if (!ok) {
                alert('D&#7919; li&#7879;u s&#7889; l&#432;&#7907;ng / gi&#225; nh&#7853;p kh&#244;ng h&#7907;p l&#7879;.');
                return false;
            }
            return true;
        });
    });
</script>
</body>
</html>
