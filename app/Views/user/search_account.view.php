<?php
 if (!(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true)) {
    // Người dùng đã đăng nhập.
    // Chuyển hướng người dùng đến trang index_account.php
    header("Location: dangnhap.php");
    // Rất quan trọng: Dừng việc thực thi script ngay sau khi chuyển hướng
    exit(); // Hoặc die();
}
if (!(isset($_GET["name"]))) {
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
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>kẻ buôn tranh</title>
    <link rel="stylesheet" href="./assets/css/search.css" />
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
      <!-- Filter Bar -->
      <div class="container">
        
        <div class="filter-sidebar">
          <h2 style="color:#a7001c">Kẻ buôn tranh</h2>
          <h4 >mang một màu sắc đặc trưng, từ thiết kế đến màu sắc đều nhuộm một màu vàng rực rỡ đậm tinh hoài cỗ của miền Nam Việt Nam 1970s.</h4>
          <h2 style="color:#a7001c">thành tựu</h2>
          <h4>Bộ sưu tập đa dạng, cập nhật thường xuyên cùng quy trình đặt hàng rõ ràng.</h4>
        </div>

        <section class="product-grid">
          <div class="search-results">
            <h1 style="color: #1A4185;">kết quả tìm kiếm:</h1>
          </div>
          <!-- Row 1 -->
          <?php

          // formatToVND removed - use format_vnd() from helpers
          $page=1;
          if(isset($_GET['page'])){
            $page=$_GET['page'];
          }       
          $sql='';
          if(isset($_GET['type'])&&isset($_GET['fromprice'])&&isset($_GET['toprice'])){
            $fromprice=$_GET['fromprice'];
            if (empty($fromprice)) {
              $fromprice = 0;
            }
            $toprice=$_GET['toprice'];
            if (empty($toprice)) {
              $toprice = 10000000000;
            }
          $typeId = isset($_GET["type"]) && $_GET["type"] !== '' ? intval($_GET["type"]) : 0;
          $sql = "SELECT t.id,t.ten,COALESCE(l.ten,t.loai) AS loai,t.gia,t.imgurl
          FROM tranh t
          LEFT JOIN loai_sanpham l ON l.id=t.loai_id
          WHERE t.trangthai=1 and t.gia between ".$fromprice." and ".$toprice."
          and t.ten COLLATE utf8mb4_unicode_ci LIKE '%".$_GET["name"]."%'" . ($typeId > 0 ? " AND t.loai_id=".$typeId : "") . "
          ORDER BY t.gia DESC LIMIT 9 OFFSET ".($page-1)*9;
          }
          else{
            $sql = "SELECT t.id,t.ten,COALESCE(l.ten,t.loai) AS loai,t.gia,t.imgurl
            FROM tranh t
            LEFT JOIN loai_sanpham l ON l.id=t.loai_id
            where t.trangthai=1 and t.ten COLLATE utf8mb4_unicode_ci LIKE '%".$_GET["name"]."%'
            ORDER BY t.gia DESC LIMIT 9 OFFSET ".($page-1)*9;
   
          }
          $result = $conn->query($sql);
          if ($result && $result->num_rows > 0) {
            $num=1;
            while($row = $result->fetch_assoc()) {
              if($num===1||$num===4||$num===7){
                echo'<div class="product-row">
                <div class="product-card">
                  <a href="product_details_account.php?pid='.htmlspecialchars($row['id']).'" class="product-image">
                    <img src="assets/img/'.htmlspecialchars($row['imgurl']).'" alt="Product 1" />
                  </a>
                  <h3 style="color:#1A4185">'.htmlspecialchars($row['ten']).'</h3>
                  <p style="color:#fff">'.htmlspecialchars($row['loai']).'</p>
                  <span class="price">'.format_vnd(htmlspecialchars($row['gia'])).'</span>
                  <a onclick="themVaoGioHang('.htmlspecialchars($row['id']).',\'1\',\''.htmlspecialchars($row['ten']).'\')" class="btn">thêm vào giỏ hàng</a>
                  </div>';
              }
              else if($num===3||$num===6||$num===9){
                echo'
                <div class="product-card">
                  <a href="product_details_account.php?pid='.htmlspecialchars($row['id']).'" class="product-image">
                    <img src="assets/img/'.htmlspecialchars($row['imgurl']).'" alt="Product 1" />
                  </a>
                  <h3 style="color:#1A4185">'.htmlspecialchars($row['ten']).'</h3>
                  <p style="color:#fff">'.htmlspecialchars($row['loai']).'</p>
                  <span class="price">'.format_vnd(htmlspecialchars($row['gia'])).'</span>
                  <a onclick="themVaoGioHang('.htmlspecialchars($row['id']).',\'1\',\''.htmlspecialchars($row['ten']).'\')" class="btn">thêm vào giỏ hàng</a>
                  </div>
                </div>';
              }
              else{
                echo '<div class="product-card">
                <a href="product_details_account.php?pid='.htmlspecialchars($row['id']).'" class="product-image">
                  <img src="assets/img/'.htmlspecialchars($row['imgurl']).'" alt="Product 1" />
                </a>
                <h3 style="color:#1A4185">'.htmlspecialchars($row['ten']).'</h3>
                <p style="color:#fff">'.htmlspecialchars($row['loai']).'</p>
                <span class="price">'.format_vnd(htmlspecialchars($row['gia'])).'</span>
                <a onclick="themVaoGioHang('.htmlspecialchars($row['id']).',\'1\',\''.htmlspecialchars($row['ten']).'\')" class="btn">thêm vào giỏ hàng</a>
              </div>';
              }
              $num=$num+1;
            }
          }
          else{
            echo '<h1 style="color:#a7001c"> Không có sản phẩm nào phù hợp với yêu cầu của bạn.</h1>';
          }
          ?>
        </section>
      </div>
      <div class="pagination">
      <?php

                  if(isset($_GET['page'])){
                    $parts1 = explode('&page', $string_before_explode, 2);
                    $string_before_explode = $parts1[0];
                  }
                  $sql='';
                  if(isset($_GET['type'])){
                    $fromprice=$_GET['fromprice'];
                    if (empty($fromprice)) {
                      $fromprice = 0;
                    }
                    $toprice=$_GET['toprice'];
                    if (empty($toprice)) {
                      $toprice = 10000000000;
                    }
                  $typeId = isset($_GET["type"]) && $_GET["type"] !== '' ? intval($_GET["type"]) : 0;
                  $sql = "SELECT COUNT(*) AS total FROM tranh where trangthai=1 and gia between ".$fromprice." and ".$toprice." and ten COLLATE utf8mb4_unicode_ci LIKE '%".$_GET["name"]."%'" . ($typeId > 0 ? " AND loai_id=".$typeId : "") . " ;";
                  }
                  else{
                    $sql = "SELECT COUNT(*) AS total FROM tranh where trangthai=1 and ten COLLATE utf8mb4_unicode_ci LIKE '%".$_GET["name"]."%' ;";
           
                  }
                  $result = $conn->query($sql);
                  if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $totalProducts = (int)$row['total'];
                    if($totalProducts!==0){
                    $totalpage=ceil($totalProducts/9);
                    for ($i = 0; $i <= $totalpage+1; $i++) {
                      if($i==0){
                        if($page==1){
                          echo'<a class="cay" href="search_account.php?'.$string_before_explode.'&page=1">&laquo;</a>';
                        }
                        else{
                          echo'<a class="cay" href="search_account.php?'.$string_before_explode.'&page='.($page-1).'">&laquo;</a>';
                        }
                      }
                      else if($i==$totalpage+1){
                        if($page==$totalpage){
                          echo'<a class="cay" href="search_account.php?'.$string_before_explode.'&page='.$totalpage.'">&raquo;</a>';
                        }
                        else{
                          echo'<a class="cay" href="search_account.php?'.$string_before_explode.'&page='.($page+1).'">&raquo;</a>';
                        }
                      }
                      else if($i==$page){
                        echo ' <a class="cay" style="background-color: #d10024;color:#fff" href="search_account.php?'.$string_before_explode.'&page='.$i.'" class="active">'.$i.'</a>';
                      }
                      else{
                        echo'<a class="cay" href="search_account.php?'.$string_before_explode.'&page='.$i.'">'.$i.'</a>';
                      }
                    }
                  }
                  } 
        ?>
    </div>
    </main>

    <footer>
      <div class="container">
        <p>Copyright © 2023 KẺ BUÔN TRANH. Ghi rõ nguồn "Kẻ buôn tranh" khi sử dụng thông tin từ trang web này.</p>
      </div>
    </footer>
    <script src="./assets/js/cart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  </body>
</html>

