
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
if(!isset($_GET['dhid'])){
    header("Location: index.php");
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

$chitiet='';
$sql="select donhang.id as id,username,donhang.diachi as diachi,donhang.sdt as sdt,phuongthuc,donhang.trangthai as trangthai,ngaydat,ngaygiao from donhang INNER JOIN
taikhoan AS tk      
ON
donhang.idkhachhang = tk.id where donhang.id=".$_GET['dhid'].";";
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
    header("Location: index.php");
}
else if($chitiet['trangthai']==5){
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin</title>
    <script src="https://unpkg.com/lucide@latest"></script>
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
            <div class="admin-content2">
            <a href="order-management.php" style=" background-color: red;
  color: #fff;
  border: none;
  padding: 5px 10px;
  border-radius: 3px;
  cursor: pointer;
  text-decoration: none;
}"  class="action-btn" style="background-color: red; color: white;">Quay lại</a>
                <h1 style="color: #1A4185;">thay đổi trạng thái đơn hàng</h1>
                <form id="orderStatusForm" method="get" action="active-change-status.php">
                    <div class="form-group">
                        <label for="order-id" >mã đơn hàng:</label>
                        <input type="text" id="order-id" name="order-id" value="<?php echo $_GET['dhid'] ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="current-status">Trạng thái hiện tại:</label>
                        <input type="text" id="current-status" name="current-status" value="<?php echo $trangthai ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="new-status">trạng thái mới:</label>
                        <?php

                        if($trangthai=='chờ xác nhận'){
                            echo'<select style="width: 102%;" id="new-status" name="new-status">
                            <option value="2">đã xác nhận</option>
                            <option value="5">đã hủy</option>
                        </select>
                            ';
                        }
                        else if($trangthai=='đã xác nhận'){
                            echo'<select style="width: 102%;" id="new-status" name="new-status">
                            <option value="3">đang giao</option>
                            <option value="5">đã hủy</option>
                        </select>
                            ';
                        }
                        else if($trangthai=='đang giao'){
                            echo'<select style="width: 102%;" id="new-status" name="new-status">
                            <option value="4">giao thành công</option>
                            <option value="5">đã hủy</option>
                        </select>
                            ';
                        }
                        ?>
                        
                    </div>
                    <button type="button" onclick="myfucn()" >cập nhật trạng thái</button>
                    
                    <script>
                        function myfucn() {
                            // Hiển thị popup thông báo
                            let ketQua = confirm("Bạn có chắc chắn muốn cập nhật trạng thái?");
                                    if (ketQua) {
                                        document.getElementById('orderStatusForm').submit();
                                    }
                        }
                    </script>
                </form>
                </div>
            </div>
        </div>
    </main>
    </main>
    <footer>
        <div class="container">
            <p>Copyright © 2023 KẺ BUÔN TRANH. Ghi rõ nguồn "Kẻ buôn tranh" khi sử dụng thông tin từ trang web này.</p>
        </div>
    </footer>
</body>
</html> 
