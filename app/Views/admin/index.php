<?php
 if (!(isset($_SESSION['loggedinad']) && $_SESSION['loggedinad'] === true)) {
    // Ng?i d?ng ? ?ng nh?p.
    // Chuyển hướng người dùng đến trang index_account.php
    header("Location: loginad.php");
    // Rất quan trọng: Dừng việc thực thi script ngay sau khi chuyển hướng
    exit(); // Hoặc die();
}
if (isset($_GET['complete'])) {
  echo "<script>        window.addEventListener('load', function() {
    setTimeout(function() {
        // Hiển thị thông báo alert
        alert('đăng nhập thành công');
    },200 );
});</script>";
}

$conn = Database::connection();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>kẻ buôn tranh - admin</title>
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
                <div class="user-info">
                    <div class="user-icon">
                        <i data-lucide="user-circle"></i>
                    </div>
                    <span class="admin-name">Admin: <?php echo $_SESSION['usernamead'] ?></span>
                    <a  href="./logoutad.php" class="logout">&#272;&#259;ng xu&#7845;t</a>
                </div>
            </div>
        </header>

        <main>
            <div class="container">
                <div class="admin-panel admin-panel-single">
                    <div class="admin-content">
                        <h1>Bảng tổng quát</h1>
                        <?php

                        $totalsold=0;
                        $totaldonhang=0;
                        $totalkhach=0;
                        $totaldoanhthu='';
                         $sql = "SELECT SUM(sl) from ctdonhang inner join donhang on ctdonhang.iddonhang=donhang.id where trangthai=4";
                         $result = $conn->query($sql);
                         if ($result && $result->num_rows > 0) {
                           $row = $result->fetch_assoc();
                           $totalsold=$row['SUM(sl)'];
                         }

                         $sql = "SELECT count(*) from donhang where trangthai=4;";
                         $result = $conn->query($sql);
                         if ($result && $result->num_rows > 0) {
                           $row = $result->fetch_assoc();
                           $totaldonhang=$row['count(*)'];
                         }
                         $sql = "SELECT count(*) from taikhoan where quyen=2;";
                         $result = $conn->query($sql);
                         if ($result && $result->num_rows > 0) {
                           $row = $result->fetch_assoc();
                           $totalkhach=$row['count(*)'];
                         }
                         // formatToVND removed - use format_vnd() from helpers
                         $sql = "SELECT SUM(dongia*sl) from ctdonhang inner join donhang on ctdonhang.iddonhang=donhang.id where trangthai=4";
                         $result = $conn->query($sql);
                         if ($result && $result->num_rows > 0) {
                           $row = $result->fetch_assoc();
                           $totaldoanhthu=$row['SUM(dongia*sl)'];
                         }
                           ?>
                           
                        <div class="dashboard-stats">
                            <div class="stat-card">
                                <h4>Tổng sản phẩm đã bán</h4>
                                <p class="stat-number"><?php echo $totalsold; ?></p>
                            </div>
                            <div class="stat-card">
                                <h4>Tổng đơn hàng đã bán</h4>
                                <p class="stat-number"><?php echo $totaldonhang; ?></p>
                            </div>
                            <div class="stat-card">
                                <h4>Tổng số khách hàng</h4>
                                <p class="stat-number"><?php echo $totalkhach; ?></p>
                            </div>
                            <div class="stat-card">
                                <h4>Tổng doanh thu</h4>
                                <p class="stat-number"><?php echo format_vnd($totaldoanhthu) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer>
            <div class="container">
                <p>Copyright © 2023 KẺ BUÔN TRANH. Ghi rõ nguồn "Kẻ buôn tranh" khi sử dụng thông tin từ trang web này.</p>
            </div>
        </footer>
    </div>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>

