<?php
 if (!(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true)) {
    // User already logged in.
    // Chuyển hướng người dùng đến trang index_account.php
    header("Location: dangnhap.php");
    // Rất quan trọng: Dừng việc thực thi script ngay sau khi chuyển hướng
    exit(); // Hoặc die();
}
if ($_SERVER["REQUEST_METHOD"] == !(empty($_POST['tranhcheck']))) {
  // Kiểm tra xem mảng 'hobbies' có được gửi đi và có phải là mảng không
  if (isset($_POST['tranhcheck']) && is_array($_POST['tranhcheck'])) {
      // $selectedHobbies = $_POST['tranhcheck']; // $selectedHobbies sẽ là một mảng chứa các giá trị của các checkbox được chọn

      // echo "Danh sach lua chon:<br>";
      // echo "<ul>";
      // foreach ($selectedHobbies as $hobby) {
      //     echo "<li>" . htmlspecialchars($hobby) . "</li>";
      // }
      // echo "</ul>";
  } else {
      // Không có checkbox nào được chọn
     
  }
}else{
  header("Location: cart.php");
}
$conn = Database::connection();

$categories = [];
$cateResult = $conn->query("SELECT id, ten FROM loai_sanpham WHERE trangthai = 1 ORDER BY id ASC");
if ($cateResult) {
    while ($cate = $cateResult->fetch_assoc()) {
        $categories[] = $cate;
    }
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
    <title>kẻ buôn tranh</title>
    <link rel="stylesheet" href="./assets/css/styles.css">
    <link rel="stylesheet" href="./assets/css/checkout.css">
    <link rel="stylesheet" href="./assets/css/cart.css">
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
          <span><i class="fas fa-phone"></i> 0909246319 -----</span>
          <span><i class="fas fa-envelope"></i> kebuontranh@gmail.com ----- </span>
          <span><i class="fas fa-map-marker-alt"></i>123/23 hòa bình</span>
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
                                <a href="account-info.php" class="login-option" style="width: 153px;">Thong tin tai khoan</a>
                <a href="order_history.php" class="login-option" style="width: 153px;">Lịch sử mua hàng</a>
            </div>
          </div>
      </div>
    </div>
    <div class="main-header">
      <div class="container" >
        <div class="logo">
          <a href="index_account.php" class="logo-link"
            ><img style="width: 200px;height: 100px;" src="assets/img/logo.png" alt="logo"></a
          >
        </div>
        <div class="search-bar" style="height:44px;">
          <input type="text" style="height:44px;color: #1A4185 ;background-color: #fedd9c;" id="tenTranhInput" placeholder="nh&#7853;p t&#234;n tranh &#7903; &#273;&#226;y" />
            <div  onclick="searchac()" class="search-button">tìm kiếm</div>
          </div>
          <div class="search-bar1">
            <a href="nangcao_account.php" class="search-button">T&#236;m ki&#7871;m n&#226;ng cao</a>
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
        <div class="container" style="justify-content:space-evenly;">
            <form action="createnewdh.php" method="post" id="dathang" class="checkout-form">
                <h1 class="page-title" style="color: #1A4185;">Đơn đặt hàng của khách hàng:                         <?php

                                 $sql = "SELECT * FROM taikhoan where username='".$_SESSION['username']."';";
                                 $result = $conn->query($sql);
                                 if ($result && $result->num_rows > 0) {
                                   $row = $result->fetch_assoc();
                                   echo $row['name'];
                                 }
                                ?></h1>
                <div class="checkout-container">
                    <div class="shipping-info">
                        <h2>Thông tin giao hàng</h2>

                        <div class="address-selection">
                                 <h5 style="color:#d10024" id="errordiachi"></h5>
                            <h3>chọn địa chỉ giao hàng</h3>
                            <select onchange="checkold()" name="address_select" id="address-select">
                                <option value="">ch&#7885;n &#273;&#7883;a ch&#7881; &#273;&#227; l&#432;u</option>
                                <?php

                                 $sql = "SELECT * FROM taikhoan where username='".$_SESSION['username']."';";
                                 $result = $conn->query($sql);
                                 if ($result && $result->num_rows > 0) {
                                   $row = $result->fetch_assoc();
                                   echo'<option value="'.$row['diachi'].'">'.$row['diachi'].'</option>';
                                 }
                                ?>
                                
                            </select>
                        </div>
                        <div class="new-address-form">
                            <h3>hoặc chọn địa chỉ mới</h3>
                            <input id="newdc" type="text" onchange="checknew()" name="newdc" placeholder="Địa chỉ cụ thể">
                            
                        </div>
                        <h5 style="color:#d10024" id="errorsdt"></h5>
                        <div class="sdt">
                        <h3>Số điện thoại</h3>
                        <?php

                                 $sql = "SELECT * FROM taikhoan where username='".$_SESSION['username']."';";
                                 $result = $conn->query($sql);
                                 if ($result && $result->num_rows > 0) {
                                   $row = $result->fetch_assoc();
                                   echo' <input type="tel"  value="'.$row['sdt'].'" id ="phone" name="phone" placeholder="Số điện thoại">';
                                 }
                                ?>
                       
                        </div>

                    </div>
                    <div class="payment-info">
                        <h2>Phương thức</h2>
                        <h3>Phương thức thanh toán</h3>
                        <div class="payment-options">
                            <label>
                                <input type="radio" name="payment" value="tiền mặt" checked onclick="toggleBankInfo(false)"> Trả tiền mặt khi nhận hàng
                            </label>
                            <label>
                                <input type="radio" name="payment" value="chuyển khoản" onclick="toggleBankInfo(true)"> Chuyển khoản
                            </label>
                            <label>
                                <input type="radio" name="payment" value="Thanh toán trực tuyến" onclick="toggleBankInfo(false)"> Thanh toán trực tuyến
                            </label>
                            <div id="bank-info" style="display:none; margin-top: 10px; padding: 10px; background: #f9f9f9; border: 1px solid #ddd;">
                                <p><strong>Thông tin chuyển khoản:</strong></p>
                                <p>Ng&#226;n h&#224;ng: MB Bank</p>
                                <p>Số tài khoản: 0909246319</p>
                                <p>Chủ tài khoản: NGO CONG THANH</p>
                                <p>Nội dung: Tên khách hàng + SĐT</p>
                            </div>
                        </div>
                        <script>
                        function toggleBankInfo(show) {
                            var bankInfo = document.getElementById('bank-info');
                            if (show) {
                                bankInfo.style.display = 'block';
                            } else {
                                bankInfo.style.display = 'none';
                            }
                        }
                        </script>
                        <h3>Vui lòng kiểm tra lại thật kĩ các thông tin trước khi đặt hàng bạn nhé.</h3>
                        <h3>K&#7867; bu&#244;n tranh xin ch&#226;n th&#224;nh c&#7843;m &#417;n c&#225;c b&#7841;n.<h3>
                        </div>
                </div>
                        <?php

                        $totalprice=0;
                                            // formatToVND removed - use format_vnd() from helpers
                        if (isset($_SESSION['cart']) && is_array($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                          echo'
                          <div>
                          <div class="cart-items">
                          <table class="cart-table">
                              <thead>
                                  <tr>
                                  <th>m&#227;</th>
                                      <th>sản phẩm</th>
                                      <th>giá</th>
                                      <th>số lượng</th>
                                      <th>tổng</th>
                                  </tr>
                              </thead>
                          <tbody>';
                          if (isset($_POST['tranhcheck']) && is_array($_POST['tranhcheck'])) {
                            $masp = $_POST['tranhcheck']; // $selectedHobbies sẽ là một mảng chứa các giá trị của các checkbox được chọn
                    
                            foreach ($masp as $ma) {
                              $sql = "SELECT * FROM tranh where id=".htmlspecialchars($ma).";";
                              $result = $conn->query($sql);
                              if ($result && $result->num_rows > 0) {
                                $row = $result->fetch_assoc();
                                echo'
                                <tr>
                                <td><input type="number" id="'.$row['id'].'"  min="1" max="100" value="'.intval($row['id']).'" class="quantity-input" readonly/>
                                </td>
                                  <td>
                                      <img src="./assets/img/'.$row['imgurl'].'" alt="an" class="cart-item-image">
                                      <div class="product-info">
                                          <h3>'.$row['ten'].'</h3>
                                          <p>'.$row['loai'].'</p>
                                      </div>
                                  </td>
                                  <td id="price'.$row['id'].'">'.format_vnd(htmlspecialchars($row['gia'])).'</td>
                                  <td style="width:75px">
                                  '.htmlspecialchars($_SESSION['cart'][$row['id']]['so_luong']).'
                                  </td>
                                  <td id="totalprice'.$row['id'].'" >'.format_vnd((float)htmlspecialchars($row['gia'])*intval($_SESSION['cart'][$row['id']]['so_luong'])).'</td>
                                  <td style="display:none;"><input style="width:20px;height:20px" type="checkbox"  name="tranhcheck[]" value="'.$row['id'].'" checked ></td>
                              </tr>
                                ';
                            }
                            $totalprice=$totalprice+(float)htmlspecialchars($row['gia'])*intval($_SESSION['cart'][$row['id']]['so_luong']);
                            }
                            echo "</ul>";
                        } 
                        //   foreach ($_SESSION['cart'] as $maSanPham => $item) {
                        //     $sql = "SELECT * FROM tranh where id=".htmlspecialchars($item['ma_san_pham']).";";
                        //     $result = $conn->query($sql);
                        //     if ($result && $result->num_rows > 0) {
                        //       $row = $result->fetch_assoc();
                        //       echo'
                        //       <tr>
                        //       <td><input type="number" id="'.$row['id'].'"  min="1" max="100" value="'.intval($row['id']).'" class="quantity-input" readonly/>
                        //       </td>
                        //         <td>
                        //             <img src="./assets/img/'.$row['imgurl'].'" alt="an" class="cart-item-image">
                        //             <div class="product-info">
                        //                 <h3>'.$row['ten'].'</h3>
                        //                 <p>'.$row['loai'].'</p>
                        //             </div>
                        //         </td>
                        //         <td id="price'.$row['id'].'">'.format_vnd(htmlspecialchars($row['gia'])).'</td>
                        //         <td style="width:75px">
                        //         '.htmlspecialchars($item['so_luong']).'
                        //         </td>
                        //         <td id="totalprice'.$row['id'].'" >'.format_vnd((float)htmlspecialchars($row['gia'])*intval($item['so_luong'])).'</td>
                            
                        //     </tr>
                        //       ';
                        //   }
                        // }
                        echo '</tbody>                    
                         </table>';  
 
                        }?>

                <div class="order-summary">
                    <h2 style="color: #d10024;">tóm tắt đơn hàng</h2>
                    <div class="summary-row">
                        <span>Tổng giá các tác phẩm:</span>
                        <span><?php echo format_vnd($totalprice) ?></span>
                    </div>
                    <div class="summary-row total">
                        <span>Tổng cộng:</span>
                        <span><?php echo format_vnd($totalprice) ?></span>
                    </div>
                    <button type="button" onclick="checkcheckout()" class="place-order-btn">đặt hàng</button>
                </div>
            </form>
        </div>
    </main>

    <footer>
      <div class="container">
        <p>Copyright © 2023 KẺ BUÔN TRANH. Ghi rõ nguồn "Kẻ buôn tranh" khi sử dụng thông tin từ trang web này.</p>
      </div>
    </footer>
    <script src="./assets/js/popup.js"></script>
</body>
</html>

