<?php
if (!(isset($_SESSION['loggedinad']) && $_SESSION['loggedinad'] === true)) {
    header("Location: loginad.php");
    exit();
}
if (!isset($_GET['id'])) {
    header("Location: import-management.php");
    exit();
}
$conn = Database::connection();
// formatToVND removed - use format_vnd() from helpers

$id = $_GET['id'];
$sql = "SELECT phieunhap.*, taikhoan.name FROM phieunhap JOIN taikhoan ON phieunhap.id_admin = taikhoan.id WHERE phieunhap.id = $id";
$result = $conn->query($sql);
$phieunhap = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết phiếu nhập</title>

<script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="../assets/css/admin-styles.css?v=20260331">
    <link rel="stylesheet" href="../assets/css/admin-ui.css?v=20260331">
</head>
<body>
    <div class="page-container">
        <header class="admin-header">
            <div class="container">
                <a href="./index.php"> <img style="width: 200px;height:100px;" src="../assets/img/logo.png" alt="logo"></a>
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
            </div>
        </header>
        <main>
            <div class="container">
                <div class="admin-panel" style="display:block;">
                <h2 style="color: #1A4185;">Chi tiết phiếu nhập #PN<?php echo $phieunhap['id']; ?></h2>
                <p><strong>Người nhập:</strong> <?php echo $phieunhap['name']; ?></p>
                <p><strong>Ngày nhập:</strong> <?php echo date('d/m/Y H:i', strtotime($phieunhap['ngaynhap'])); ?></p>
                <p><strong>Ghi chú:</strong> <?php echo $phieunhap['ghichu']; ?></p>
                <br>
                <table class="product-table" style="width:100%">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Số lượng nhập</th>
                            <th>Giá nhập</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $sql = "SELECT ctphieunhap.*, tranh.ten FROM ctphieunhap JOIN tranh ON ctphieunhap.idtranh = tranh.id WHERE idphieunhap = $id";
                        $dt_result = $conn->query($sql);
                        while($row = $dt_result->fetch_assoc()) {
                            echo "<tr>
                                <td>" . $row['ten'] . "</td>
                                <td>" . $row['soluong'] . "</td>
                                <td>" . format_vnd($row['gianhap']) . "</td>
                                <td>" . format_vnd($row['soluong'] * $row['gianhap']) . "</td>
                            </tr>";
                        }
                        ?>
                        <tr>
                            <td colspan="3" style="text-align:right"><strong>Tổng cộng:</strong></td>
                            <td style="color:#d10024; font-weight:bold"><?php echo format_vnd($phieunhap['tongtien']); ?></td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

