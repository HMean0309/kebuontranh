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
if(!isset($_GET['id'])){
    header("Location: index.php");
}

$chitiet='';
$sql="select donhang.id as id,username,donhang.diachi as diachi,donhang.sdt as sdt,phuongthuc,donhang.trangthai as trangthai,ngaydat,ngaygiao from donhang INNER JOIN
taikhoan AS tk      
ON
donhang.idkhachhang = tk.id where donhang.id=".$_GET['id'].";";
$result = $conn->query($sql);
if ($result && $result->num_rows == 0) {
  header("Location: index.php");
}
else{
  $chitiet = $result->fetch_assoc();
}
$trangthai='';
if($chitiet['trangthai']==1){
  $trangthai="chờ xác nhận";
}
else if($chitiet['trangthai']==2){
  $trangthai="đã xác nhận";
}
else if($chitiet['trangthai']==3){
  $trangthai="đang giao";
}
else if($chitiet['trangthai']==4){
  $trangthai="giao thành công";
}
else if($chitiet['trangthai']==5){
  $trangthai="đã hủy";
}
$string_before_explode='';
$scheme = 'http'; // Mặc định là http
if (isset($_SERVER['REQUEST_SCHEME'])) {
    $scheme = $_SERVER['REQUEST_SCHEME'];
} elseif (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    $scheme = 'https';
}
// 2. Lấy tên máy chủ (domain)
$host = $_SERVER['HTTP_HOST'];

// 3. Lấy đường dẫn và chuỗi truy vấn
$request_uri = $_SERVER['REQUEST_URI'];

// 4. Kết hợp lại để tạo URL đầy đủ
$current_page_url = $scheme . '://' . $host . $request_uri;

// In ra URL của trang hiện tại
$parts_before_explode = explode('?', $current_page_url, 2); // Giới hạn 2 để chỉ tách ở dấu '?' đầu tiên
$string_before_explode = isset($parts_before_explode[1]) ? $parts_before_explode[1] : '';; // Lấy phần tử đầu tiên
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://unpkg.com/lucide@latest"></script>
    <title>admin</title>
    <link rel="stylesheet" href="../assets/css/admin-styles.css?v=20260331">
    <link rel="stylesheet" href="../assets/css/admin-ui.css?v=20260331">
</head>
<body>
<header class="admin-header">
            <div class="container">
            <a href="./index.php"> <img style="width: 200px;height:100px;" src="../assets/img/logo.png" alt="logo"></a>                <nav>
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
            <div class="order-details">
                <div class="order-header">
                    <h1 style="color: #1A4185;" class="order-id">Mã đơn hàng: <?php echo $chitiet['id'] ?></h1>
                    <div class="order-actions">
                        <?php if(!($chitiet['trangthai']==5||$chitiet['trangthai']==4)){
                        echo '<a href="./Change_order_status.php?dhid='.$chitiet['id'].'" class="btn btn-primary">
                            <i class="fas fa-truck"></i> Thay đổi trạng thái
                        </a>';}?>
                        
                </div>
                
                </div>
                <div class="order-dates">
                    <b>Khách hàng: <?php echo $chitiet['username'] ?></b>
                </div>
                <div class="order-dates">
                        <p>trạng thái: <?php echo $trangthai ?></p>
                        <p>ngày đặt đơn: <?php echo $chitiet['ngaydat'] ?></p>
                        <p>ngày giao: <?php if(empty($chitiet['ngaygiao'])){
                          echo 'chưa giao';
                        }else{
                          echo $chitiet['ngaygiao'];
                        } ?></p>
                    </div>

                <div class="order-items">
                    <h2 class="section-title" style="color: #1A4185;">Danh sách tranh</h2>
                    <?php

                              // formatToVND removed - use format_vnd() from helpers
                    $sql="select sp.imgurl,sp.ten,sp.loai,dongia,sl,ctdonhang.iddonhang from ctdonhang INNER JOIN
                    tranh AS sp      
                ON
                    ctdonhang.idtranh = sp.id where ctdonhang.iddonhang=".$chitiet['id'];
                     $result = $conn->query($sql);
                     if ($result && $result->num_rows > 0) {
                       $num=1;
                       while($row = $result->fetch_assoc()) {
                        echo'
                        <div class="product-item">
                        <img src="../assets/img/'.$row['imgurl'].'" alt="Product 1" class="product-image2">
                        <div class="product-details">
                        <h3  style="color: #1A4185;" class="product-title">'.$row['ten'].'</h3>
                            <p class="product-description">'.$row['loai'].'</p>
                            <div class="item-price">
                                <span style="color: #d10024;">'.format_vnd($row['dongia']).'</span>
                                <span style="color: #d10024;" class="quantity"> / số lượng: '.$row['sl'].'</span>
                            </div>
                        </div>
                    </div>
                        ';

                       }}
                       $sql= "SELECT sum(dongia*sl) as sun from ctdonhang where iddonhang=".$chitiet['id'] ;
                       $result1 = $conn->query($sql);
                       $rowcon = $result1->fetch_assoc();
                    ?>
               
                </div>

                <div class="order-summary">
                    <h2>tóm tắt đơn hàng</h2>
                    <div class="summary-row">
                        <span>tổng giá các tác phẩm:</span>
                        <span><?php echo format_vnd($rowcon['sun']); ?></span>
                    </div>
                    <div class="summary-row total">
                        <span>tổng cộng:</span>
                        <span><?php echo format_vnd($rowcon['sun']); ?></span>
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info-section">
                        <h2 style="color: #d10024;">Thông tin giao hàng</h2>
                        <p><strong>Địa chỉ:</strong></p>
                        <p><?php echo $chitiet['diachi'] ?></p>
                        <p><strong>SĐT: </strong><?php echo $chitiet['sdt'] ?></p>
                    </div>

                    <div class="info-section">
                        <h2 style="color: #d10024">Thông tin thanh toán</h2>
                        <p><strong>phương thức:</strong> <?php echo $chitiet['phuongthuc'] ?></p>
            
                        </div>

                </div>
                </div>
            </div>
            <div>
                <script>
                    lucide.createIcons();
                </script>
            </div>
        </div>
    </main>
    <footer style="background-color: #FBBF49;">
        <div class="container" style="background-color: #FBBF49; color: #1A4185;">
            <p>Copyright © 2023 KẺ BUÔN TRANH. Ghi rõ nguồn "Kẻ buôn tranh" khi sử dụng thông tin từ trang web này.</p>
        </div>
    </footer>
</body>
</html>

