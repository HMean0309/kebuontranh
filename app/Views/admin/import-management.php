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

// Ensure schema columns exist (compatible with older MySQL without IF NOT EXISTS)
try { $conn->query("ALTER TABLE phieunhap ADD COLUMN trangthai TINYINT NOT NULL DEFAULT 1"); } catch (Throwable $e) {}
try { $conn->query("ALTER TABLE phieunhap ADD COLUMN ngayhoanthanh TIMESTAMP NULL DEFAULT NULL"); } catch (Throwable $e) {}

// ---------- Handle "Hoàn thành phiếu" POST ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complete_import'])) {
    $cid = (int) ($_POST['import_id'] ?? 0);

    if ($cid > 0) {
        $conn->begin_transaction();
        try {
            // Lock the import slip
            $stmt = $conn->prepare('SELECT id, trangthai FROM phieunhap WHERE id = ? FOR UPDATE');
            $stmt->bind_param('i', $cid);
            $stmt->execute();
            $res = $stmt->get_result();
            $slip = $res ? $res->fetch_assoc() : null;
            $stmt->close();

            if (!$slip) {
                throw new RuntimeException('Phiếu nhập không tồn tại.');
            }
            if ((int) $slip['trangthai'] !== 0) {
                throw new RuntimeException('Phiếu nhập đã được hoàn thành trước đó.');
            }

            // Fetch detail lines
            $stmt = $conn->prepare('SELECT idtranh, soluong, gianhap FROM ctphieunhap WHERE idphieunhap = ?');
            $stmt->bind_param('i', $cid);
            $stmt->execute();
            $lines = $stmt->get_result();
            $items = [];
            while ($lines && $row = $lines->fetch_assoc()) {
                $items[] = $row;
            }
            $stmt->close();

            if (empty($items)) {
                throw new RuntimeException('Phiếu nhập không có sản phẩm nào.');
            }

            // Update each product: giá vốn bình quân + số lượng tồn + giá bán
            foreach ($items as $item) {
                $pid   = (int) $item['idtranh'];
                $qtyIn = (int) $item['soluong'];
                $prIn  = (float) $item['gianhap'];

                // Get current product info
                $stmt = $conn->prepare('SELECT soluong, gia_von, loinhuan FROM tranh WHERE id = ? FOR UPDATE');
                $stmt->bind_param('i', $pid);
                $stmt->execute();
                $pRes = $stmt->get_result();
                $prod = $pRes ? $pRes->fetch_assoc() : null;
                $stmt->close();

                if (!$prod) {
                    continue;
                }

                $curQty  = (int) $prod['soluong'];
                $curCost = (float) $prod['gia_von'];
                $profit  = (float) $prod['loinhuan'];

                // Giá vốn bình quân = (tồn * giá vốn cũ + SL nhập * giá nhập) / (tồn + SL nhập)
                $newQty  = $curQty + $qtyIn;
                if ($newQty > 0) {
                    $newCost = ($curQty * $curCost + $qtyIn * $prIn) / $newQty;
                } else {
                    $newCost = $prIn;
                }

                // Giá bán = giá vốn * (1 + % lợi nhuận / 100)
                $newPrice = round($newCost * (1 + $profit / 100));

                $stmt = $conn->prepare('UPDATE tranh SET soluong = ?, gia_von = ?, gia = ? WHERE id = ?');
                $stmt->bind_param('iddi', $newQty, $newCost, $newPrice, $pid);
                $stmt->execute();
                $stmt->close();
            }

            // Mark import slip as completed
            $stmt = $conn->prepare('UPDATE phieunhap SET trangthai = 1, ngayhoanthanh = NOW() WHERE id = ?');
            $stmt->bind_param('i', $cid);
            $stmt->execute();
            $stmt->close();

            $conn->commit();

            header('Location: import-management.php?completed=1');
            exit();
        } catch (Throwable $e) {
            $conn->rollback();
            $errorMsg = $e->getMessage();
        }
    }
}

// ---------- Pagination ----------
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

// Count total
$totalRow = $conn->query('SELECT COUNT(*) AS total FROM phieunhap');
$total = $totalRow ? (int) $totalRow->fetch_assoc()['total'] : 0;
$totalPages = max(1, (int) ceil($total / $perPage));

// Fetch import slips
$stmt = $conn->prepare(
    'SELECT p.id, p.ngaynhap, p.tongtien, p.ghichu, p.trangthai, p.ngayhoanthanh, t.name AS admin_name
     FROM phieunhap p
     JOIN taikhoan t ON p.id_admin = t.id
     ORDER BY p.id DESC
     LIMIT ? OFFSET ?'
);
$stmt->bind_param('ii', $perPage, $offset);
$stmt->execute();
$slips = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý nhập hàng</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="../assets/css/admin-styles.css?v=20260331">
    <link rel="stylesheet" href="../assets/css/admin-ui.css?v=20260331">
    <style>
        .status-pill {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 13px;
        }
        .status-draft  { background: #fef3c7; color: #92400e; }
        .status-done   { background: #dcfce7; color: #166534; }
        .alert-box {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-weight: 700;
        }
        .alert-success { background: #ecfdf5; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error   { background: #fff1f2; color: #b91c1c; border: 1px solid #fecdd3; }
        .action-group {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: nowrap;
        }
        .action-group .action-btn,
        .action-group .btn-complete {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            border: none;
            text-align: center;
        }
        .action-group .action-btn {
            background: #1A4185;
            color: #fff;
        }
        .action-group .action-btn:hover { background: #153670; }
        .action-group .btn-complete {
            background: #15803d;
            color: #fff;
        }
        .action-group .btn-complete:hover { background: #166534; }
        .completed-date {
            color: #6b7280;
            font-size: 12px;
            white-space: nowrap;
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
                    <h2>Quản lý kho</h2>
                    <ul>
                        <li><a class="active" href="./import-management.php">Phiếu nhập kho</a></li>
                        <li><a href="./add-import.php">Tạo phiếu nhập mới</a></li>
                    </ul>
                </div>

                <div class="admin-content">
                    <h2 class="panel-title">Danh sách phiếu nhập kho</h2>

                    <?php if (isset($_GET['completed'])): ?>
                        <div class="alert-box alert-success">Phiếu nhập đã được hoàn thành. Giá vốn, số lượng tồn và giá bán đã được cập nhật.</div>
                    <?php endif; ?>
                    <?php if (isset($_GET['saved'])): ?>
                        <div class="alert-box alert-success">Đã lưu phiếu nhập thành công.</div>
                    <?php endif; ?>
                    <?php if (isset($errorMsg)): ?>
                        <div class="alert-box alert-error"><?php echo htmlspecialchars($errorMsg); ?></div>
                    <?php endif; ?>

                    <div style="margin-bottom:14px;">
                        <a href="add-import.php" class="btn" style="display:inline-block;">+ Tạo phiếu nhập mới</a>
                    </div>

                    <?php if ($slips && $slips->num_rows > 0): ?>
                    <table class="product-table">
                        <thead>
                            <tr>
                                <th>Mã phiếu</th>
                                <th>Ngày tạo</th>
                                <th>Người tạo</th>
                                <th>Tổng tiền</th>
                                <th>Ghi chú</th>
                                <th>Trạng thái</th>
                                <th style="width:180px">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $slips->fetch_assoc()): ?>
                            <?php $isDraft = (int) $row['trangthai'] === 0; ?>
                            <tr>
                                <td>#PN<?php echo (int) $row['id']; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['ngaynhap'])); ?></td>
                                <td><?php echo htmlspecialchars($row['admin_name']); ?></td>
                                <td><?php echo format_vnd($row['tongtien']); ?></td>
                                <td><?php echo htmlspecialchars((string) ($row['ghichu'] ?? '')); ?></td>
                                <td>
                                    <span class="status-pill <?php echo $isDraft ? 'status-draft' : 'status-done'; ?>">
                                        <?php echo $isDraft ? 'Nháp' : 'Đã hoàn thành'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a href="detail-import.php?id=<?php echo (int) $row['id']; ?>" class="action-btn">Xem</a>
                                        <?php if ($isDraft): ?>
                                            <a href="add-import.php?id=<?php echo (int) $row['id']; ?>" class="action-btn">Sửa</a>
                                            <form method="post" action="" style="margin:0;" onsubmit="return confirm('Bạn có chắc muốn hoàn thành phiếu nhập #PN<?php echo (int) $row['id']; ?>? Sau khi hoàn thành sẽ không thể sửa và giá vốn/tồn kho sẽ được cập nhật.');">
                                                <input type="hidden" name="import_id" value="<?php echo (int) $row['id']; ?>">
                                                <button type="submit" name="complete_import" value="1" class="btn-complete">Hoàn thành</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="completed-date"><?php echo $row['ngayhoanthanh'] ? date('d/m/Y H:i', strtotime($row['ngayhoanthanh'])) : ''; ?></span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a class="cay" href="import-management.php?page=<?php echo $page - 1; ?>">&laquo;</a>
                        <?php endif; ?>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a class="cay" <?php echo $i === $page ? 'style="background-color:#d10024;color:#fff"' : ''; ?>
                               href="import-management.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        <?php endfor; ?>
                        <?php if ($page < $totalPages): ?>
                            <a class="cay" href="import-management.php?page=<?php echo $page + 1; ?>">&raquo;</a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <?php else: ?>
                        <p style="color:#6b7280;">Chưa có phiếu nhập nào. <a href="add-import.php">Tạo phiếu nhập mới</a>.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>
<script>lucide.createIcons();</script>
</body>
</html>
