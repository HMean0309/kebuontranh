<?php
if (!(isset($_SESSION['loggedinad']) && $_SESSION['loggedinad'] === true)) {
    header("Location: loginad.php");
    exit();
}
$conn = Database::connection();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST['action'] ?? '';
    $name = trim($_POST['ten'] ?? '');
    $desc = trim($_POST['mota'] ?? '');
    $id = intval($_POST['id'] ?? 0);

    if ($action === 'add' && $name !== '') {
        $stmt = $conn->prepare("INSERT INTO loai_sanpham (ten, mota, trangthai) VALUES (?, ?, 1)");
        $stmt->bind_param("ss", $name, $desc);
        $stmt->execute();
        $stmt->close();
        header("Location: category-management.php");
        exit();
    }

    if ($action === 'edit' && $id > 0 && $name !== '') {
        $stmt = $conn->prepare("UPDATE loai_sanpham SET ten = ?, mota = ? WHERE id = ?");
        $stmt->bind_param("ssi", $name, $desc, $id);
        $stmt->execute();
        $stmt->close();
        header("Location: category-management.php");
        exit();
    }
}

if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $toggle = intval($_GET['toggle']) === 1 ? 1 : 0;
    $stmt = $conn->prepare("UPDATE loai_sanpham SET trangthai = ? WHERE id = ?");
    $stmt->bind_param("ii", $toggle, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: category-management.php");
    exit();
}

$editData = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT id, ten, mota FROM loai_sanpham WHERE id = ?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $editData = $result->fetch_assoc();
    }
    $stmt->close();
}

$categories = $conn->query("SELECT id, ten, mota, trangthai FROM loai_sanpham ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin - danh mục</title>

<script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .inline-form { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-bottom: 18px; }
        .inline-form input { min-width: 220px; }
    </style>
    <link rel="stylesheet" href="../assets/css/admin-styles.css?v=20260331">
    <link rel="stylesheet" href="../assets/css/admin-ui.css?v=20260331">
</head>
<body>
<div class="page-container">
    <header class="admin-header">
        <div class="container">
            <a href="./index.php"><img style="width: 200px;height:100px;" src="../assets/img/logo.png" alt="logo"></a>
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
                <span class="admin-name">Admin: <?php echo htmlspecialchars($_SESSION['usernamead']); ?></span>
                <a href="./logoutad.php" class="logout">&#272;&#259;ng xu&#7845;t</a>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="admin-panel admin-panel-single">
                <section class="card" style="width:100%">
                    <h2 style="color: #b91c1c;">Quản lý danh mục loại sản phẩm</h2>

                    <form method="post" class="inline-form">
                        <input type="hidden" name="action" value="<?php echo $editData ? 'edit' : 'add'; ?>">
                        <input type="hidden" name="id" value="<?php echo $editData ? intval($editData['id']) : 0; ?>">
                        <input type="text" name="ten" placeholder="Tên loại sản phẩm" maxlength="255" required value="<?php echo $editData ? htmlspecialchars($editData['ten']) : ''; ?>">
                        <input type="text" name="mota" placeholder="Mô tả ngắn (tuỳ chọn)" maxlength="255" value="<?php echo $editData ? htmlspecialchars($editData['mota'] ?? '') : ''; ?>">
                        <button type="submit" class="btn"><?php echo $editData ? 'Cập nhật' : 'Thêm mới'; ?></button>
                        <?php if ($editData): ?>
                            <a class="action-btn" href="category-management.php" style="background:#999">Hủy</a>
                        <?php endif; ?>
                    </form>

                    <table>
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên loại</th>
                            <th>Mô tả</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if ($categories && $categories->num_rows > 0): ?>
                            <?php while ($row = $categories->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo intval($row['id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['ten']); ?></td>
                                    <td><?php echo htmlspecialchars($row['mota'] ?? ''); ?></td>
                                    <td><?php echo intval($row['trangthai']) === 1 ? 'Đang dùng' : 'Ẩn'; ?></td>
                                    <td>
                                        <a class="action-btn" href="category-management.php?edit=<?php echo intval($row['id']); ?>">Sửa</a>
                                        <?php if (intval($row['trangthai']) === 1): ?>
                                            <a class="action-btn-remove" href="category-management.php?toggle=0&id=<?php echo intval($row['id']); ?>">Ẩn</a>
                                        <?php else: ?>
                                            <a class="action-btn" style="background:#2e7d32" href="category-management.php?toggle=1&id=<?php echo intval($row['id']); ?>">Hiện</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5">Chưa có danh mục nào.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </section>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>Copyright © 2023 KẺ BUÔN TRANH.</p>
        </div>
    </footer>
</div>
<script>lucide.createIcons();</script>
</body>
</html>
