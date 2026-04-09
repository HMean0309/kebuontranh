<?php
 if (!(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true)) {
    // User already logged in.
    // Chuyển hướng người dùng đến trang index_account.php
    header("Location: dangnhap.php");
    // Rất quan trọng: Dừng việc thực thi script ngay sau khi chuyển hướng
    exit(); // Hoặc die();
}
if (!(isset($_GET['dhid']))) {
  header("Location: index_account.php");
}
$conn = Database::connection();

$categories = [];
$cateResult = $conn->query("SELECT id, ten FROM loai_sanpham WHERE trangthai = 1 ORDER BY id ASC");
if ($cateResult) {
    while ($cate = $cateResult->fetch_assoc()) {
        $categories[] = $cate;
    }
}
$chitiet='';
$sql="SELECT id from taikhoan where username='".$_SESSION['username'] ."';";
          $result = $conn->query($sql);
          $row = $result->fetch_assoc();
$sql="select * from donhang where id=".$_GET['dhid']." and idkhachhang=".$row['id'];
$result = $conn->query($sql);
if ($result && $result->num_rows == 0) {
  header("Location: index_account.php");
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

$sqlcheck="select trangthai from taikhoan where username='".$_SESSION['username']."'";
$resultcheck = $conn->query($sqlcheck);
   $rowcheck = $resultcheck->fetch_assoc();
   if($rowcheck['trangthai']==0){
    header("Location: logout.php");
   }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kẻ Buôn Tranh</title>
    <link rel="stylesheet" href="./assets/css/styles.css?v=20260331d">
    <link rel="stylesheet" href="./assets/css/order_id_history.css?v=20260331d">
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
    />
</head>
<body>
<header>
      <div class="top-bar">
        <div class="container">
          <div class="contact-info">
            <span><i class="fas fa-phone"></i>0909246319 -----</span>
            <span><i class="fas fa-envelope"></i> kebuontranh@gmail.com -----</span>
            <span><i class="fas fa-map-marker-alt"></i> 123/23 hòa bình</span>
          </div>
          <div class="user-actions">
            <a class="login-link">
                <i class="fas fa-user"></i>
                <span class ="name">Thanhngo0812@gmail.com</span>
                <?php

                 echo "<script>document.querySelector('.name').innerHTML='".$_SESSION['username']."';</script>"; ?>
            </a>

            <div class="login-dropdown">
                <a href="logout.php" class="login-option" style="text-align: center;">Đăng xuất</a>
                <a href="account-info.php" class="login-option" style="width: 153px;">Thông tin tài khoản</a>
                <a href="order_history.php" class="login-option" style="width: 153px;">Lịch sử mua hàng</a>
            </div>
          </div>
        </div>
      </div>
      <div class="main-header">
        <div class="container">
          <div class="logo">
            <a href="index_account.php" class="logo-link"
              ><img style="width: 200px;height: 100px;" src="assets/img/logo.png" alt="logo"></a
            >
          </div>
          <div class="search-bar">
          <input type="text" style="color:#1A4185;" id="tenTranhInput" placeholder="nhập tên tranh ở đây">
            <div onclick="searchac()" class="search-button">tìm kiếm</div>
          </div>
          <div class="search-bar1">
            <a href="nangcao_account.php" class="search-button">Tìm kiếm nâng cao</a>
          </div>
          <div class="user-menu">
            <a href="cart.php" class="icon"><i class="fas fa-shopping-cart"></i></a>
          </div>

        </div>
      </div>
      <nav>
        <div class="container">
          <ul>
          <li><a href="index_account.php">Trang chủ</a></li>
        <?php foreach ($categories as $category): ?>
          <li><a href="category_account.php?cid=<?php echo (int)$category['id']; ?>"><?php echo htmlspecialchars(mb_convert_case((string)$category['ten'], MB_CASE_TITLE, 'UTF-8')); ?></a></li>
        <?php endforeach; ?>
          </ul>
        </div>
      </nav>
    </header>

    <main>
        <div class="container">
            <div class="order-details-container">
                <div class="order-header">
                    <div class="breadcrumb">
                        <a href="index_account.php">Trang chủ</a> /
                        <a href="order_history.php">Lịch sử mua hàng</a> /
                        <span> mã đơn hàng: <?php echo $chitiet['id'] ?></span>
                    </div>
                    <div class="order-title">
                        <h1 style="color: #d10024;">M&#227; &#273;&#417;n h&#224;ng: <?php echo $chitiet['id'] ?></h1>
                    </div>
                    <div class="order-info">
                        <b>Trạng thái: <?php echo $trangthai ?></b>
                        <p>Ngày đặt đơn: <?php echo $chitiet['ngaydat'] ?></p>
                        <p>Ngày giao: <?php if(empty($chitiet['ngaygiao'])){
                          echo 'chưa giao';
                        }else{
                          echo $chitiet['ngaygiao'];
                        } ?></p>
                    </div>
                </div>

                <div class="order-items">
                    <h2 style="color: #d10024;">Danh sách sản phẩm</h2>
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
                        <div class="item">
                        <img src="./assets/img/'.$row['imgurl'].'" alt="Product 1" class="item-image">
                        <div class="item-details">
                            <h3 style="color: #d10024;">'.$row['ten'].'</h3>
                            <p>'.$row['loai'].'</p>
                            <div class="item-price">
                                <span style="color: #1A4185;">'.format_vnd($row['dongia']).'</span>
                                <span style="color: #1A4185;" class="quantity"> / số lượng: '.$row['sl'].'</span>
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
                    <h2>Tóm tắt đơn hàng</h2>
                    <div class="summary-row">
                        <span>Tổng giá các tác phẩm:</span>
                        <span><?php echo format_vnd($rowcon['sun']); ?></span>
                    </div>
                    <div class="summary-row total">
                        <span>T&#7893;ng c&#7897;ng:</span>
                        <span><?php echo format_vnd($rowcon['sun']); ?></span>
                    </div>
                </div>

                <div class="shipping-payment-info">
                    <div class="shipping-info">
                        <h2 style="color: #d10024;">Thông tin giao hàng</h2>
                        <p><strong>Địa chỉ:</strong></p>
                        <p><?php echo $chitiet['diachi'] ?></p>
                        <p><strong>SĐT:</strong> <?php echo $chitiet['sdt'] ?></p>
                    </div>
                    <div class="payment-info">
                        <h2 style="color: #d10024">Thông tin thanh toán</h2>
                        <p><strong>Phương thức:</strong> <?php echo $chitiet['phuongthuc'] ?></p>
                    </div>
                </div>
                <form action="cancel.php?dhid=<?php echo $chitiet['id']  ?>" method="get" id="cancel" class="checkout-form"> 
                  <input type="hidden" id="dhid" name="dhid" value="<?php echo $chitiet['id']  ?>" >
              </form>
                <?php

        if($chitiet['trangthai']==1){
          echo '          <div onclick="cancelconfirm()" class="search-bar2" style="margin-top:30px;width:150px">
          <a  class="search-button">H&#7911;y &#273;&#417;n h&#224;ng</a>
        </div>';

        }
        else if($chitiet['trangthai']==5){

        }
        else{
          
          echo'<div >
          <h4 style="color:#d10024;margin-top:15px">*Bạn không thể hủy đơn hàng đã qua xác nhận</h4>
           </div>';
        }
        ?>
            </div>
        </div>

    </main>

    <footer>
      <div class="container">
        <p>Copyright © 2026 KẺ BUÔN TRANH.</p>
      </div>
    </footer>
    <script src="./assets/js/popup.js"></script>
</body>
</html>
