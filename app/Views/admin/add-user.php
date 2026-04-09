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
$check=0;
function isValidVietnamesePhoneNumber(string $phoneNumber): bool
{
    // Biểu thức chính quy kiểm tra SĐT Việt Nam (10 số bắt đầu bằng 0 hoặc +84)
    // Bao gồm các đầu số di động phổ biến: 03, 05, 07, 08, 09
    $pattern = '/^(0[35789]\d{8}|\+84[35789]\d{8})$/';

    // Loại bỏ khoảng trắng hoặc dấu gạch ngang nếu có thể người dùng nhập vào
    $phoneNumber = str_replace([' ', '-'], '', $phoneNumber);

    // Thực hiện kiểm tra
    if (preg_match($pattern, $phoneNumber)) {
        return true; // Khớp với định dạng
    } else {
        return false; // Không khớp
    }
}
 if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username =$_POST["username"] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmpassword = $_POST['confirmpassword'] ?? '';
    $diachi =$_POST["full_dc"] ?? '';
    $name =$_POST["name"] ?? '';
    $sdt =$_POST["sdt"] ?? '';
    $quyen=$_POST["role"];
    if(empty($name)){
        $check=1;

    }
    if(empty($diachi)){
        $check=1;

    }
    if (empty($username)) {
        $check=1;
    }
    else if(mb_strlen($username) < 8){
        $check=1;
    }
    else{
        $sql = "SELECT username FROM taikhoan WHERE username = N'"  . $username . "'";
        $result = $conn->query($sql);
        if ($result && $result->num_rows == 1) {
            $check=1;
        }

    }

    if (empty($password)) {
        $check=1;
    }
    else if(mb_strlen($password) < 8){
        $check=1;
    }

    if (empty($confirmpassword)) {
        $check=1;
    }
    else if(!($password===$confirmpassword)){
        $check=1;
    }
    if(empty($sdt)){
        $check=1;
    }
    else if(!isValidVietnamesePhoneNumber($sdt)){
        $check=1;

    }
    if($check==0){
        $sql = "SELECT MAX(id) + 1 AS max FROM webbantranh.taikhoan;";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        $max = $row['max'];
        $sql ="INSERT INTO taikhoan (id,name,diachi,username, matkhau, quyen, trangthai,sdt) VALUES ($max,N'$name',N'$diachi',N'$username', N'$password', $quyen, 1,'$sdt');";
        $result = $conn->query($sql);
        header("Location: user-management.php");
    }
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
                <div class="admin-panel">
                    <div class="admin-sidebar">
                        <h2>Quản lý người dùng</h2>
                        <ul>
                            <li><a href="./user-management.php">Danh sách người dùng</a></li>
                            <li><a class="active" href="./add-user.php">Thêm người dùng mới</a></li>
                        </ul>
                    </div>
                    <div class="admin-content">
                        <div class="panel-card">
                        <h2 class="panel-title">Thêm người dùng mới</h2>
                        <form class="user-form" action="add-user.php" method="post" onsubmit="return validateAddUser();">
                        <div class="form-group">
                                <label for="email">Họ và tên</label>
                                <input type="text" id="name" name="name" required minlength="2" maxlength="100">
                            </div>
                            <div class="form-group errorname">
                            <!-- <h5 style="color:#a7001c">bạn chưa nhập username</h5> -->
                    </div>
                            <div class="form-group">
                                <label for="email">Tên đăng nhập</label>
                                <input type="text" id="username" name="username" required minlength="8" maxlength="50">
                            </div>
                            <div class="form-group errorusername">
                            <!-- <h5 style="color:#a7001c">bạn chưa nhập username</h5> -->
                    </div>
                            <div class="form-group">
                                <label for="password">Mật khẩu</label>
                                <div class="password-input">
                                    <input type="password" id="password" name="password" required minlength="8" maxlength="255">
                                    <button type="button" class="password-toggle" aria-label="Toggle password visibility">
                                    </button>
                                </div>
                            </div>
                            <div class="form-group errorpassword">
                            <!-- <h5 style="color:#a7001c">bạn chưa nhập username</h5> -->
                    </div>
                            <div class="form-group">
                                <label for="password">Xác nhận mật khẩu</label>
                                <div class="password-input">
                                    <input type="password" id="confirmpassword" name="confirmpassword" required minlength="8" maxlength="255">
                                    <button type="button" class="password-toggle" aria-label="Toggle password visibility">
                                    </button>
                                </div>
                            </div>
                            <div class="form-group errorconfirmpassword">
                            <!-- <h5 style="color:#a7001c">bạn chưa nhập username</h5> -->
                    </div>
                            <div class="form-group">
                                <label for="role">Ph&#226;n quy&#7873;n</label>
                                <select id="role" name="role" >
                                    <option value="2">Người dùng</option>
                                    <option value="3">Admin</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="full_dc">Địa chỉ</label>
                                <input type="text" id="full_dc" name="full_dc" placeholder="Địa chỉ cụ thể" required minlength="5" maxlength="255">

                            </div>
                            <div class="form-group errordiachi">
                            <!-- <h5 style="color:#a7001c">bạn chưa nhập username</h5> -->
                    </div>
                            <div class="form-group">
                        <label for="full_dc">Số điện thoại</label>
                        <input type="text" name="sdt" id="sdt" required pattern="^(0[35789]\\d{8}|\\+84[35789]\\d{8})$" maxlength="12">
                        </div>
                        <div class="form-group errorsdt">
                            <!-- <h5 style="color:#a7001c">bạn chưa nhập username</h5> -->
                    </div>
                            <div class="form-actions">
                                <button type="submit" class="action-btn">Thêm</button>
                            </div>
                        </form>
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
        function validateAddUser() {
            var phone = document.getElementById('sdt').value.trim();
            var pass = document.getElementById('password').value;
            var confirmPass = document.getElementById('confirmpassword').value;
            var phoneRegex = /^(0[35789]\d{8}|\+84[35789]\d{8})$/;
            if (!phoneRegex.test(phone)) {
                alert('So dien thoai khong hop le.');
                document.getElementById('sdt').focus();
                return false;
            }
            if (pass !== confirmPass) {
                alert('Xac nhan mat khau khong khop.');
                document.getElementById('confirmpassword').focus();
                return false;
            }
            return true;
        }
    </script>
</body>
</html>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo"<script>
    document.getElementById('name').value='$name';
    document.getElementById('username').value='$username';
    document.getElementById('password').value='$password';
    document.getElementById('confirmpassword').value='$confirmpassword';
    document.getElementById('full_dc').value='$diachi';
    document.getElementById('sdt').value='$sdt';
    </script>";
  if(empty($name)){
    $check=1;
    echo "<script>document.querySelector('.errorname').innerHTML='<h5 style=\"color:#a7001c\">*bạn chưa nhập họ và tên</h5>';</script>";        

}
if(empty($diachi)){
    echo "<script>document.querySelector('.errordiachi').innerHTML='<h5 style=\"color:#a7001c\">*bạn chưa nhập địa chỉ</h5>';</script>";        

}
if (empty($username)) {
    echo "<script>document.querySelector('.errorusername').innerHTML='<h5 style=\"color:#a7001c\">*bạn chưa nhập tên đăng nhập</h5>';</script>";        
}
else if(mb_strlen($username) < 8){
    echo "<script>document.querySelector('.errorusername').innerHTML='<h5 style=\"color:#a7001c\">*tên đăng nhập phải có tối thiểu 8 kí tự</h5>';</script>";        
}
else{
    $sql = "SELECT username FROM taikhoan WHERE username = N'"  . $username . "'";
    $result = $conn->query($sql);
    if ($result && $result->num_rows == 1) {
        echo "<script>document.querySelector('.errorusername').innerHTML='<h5 style=\"color:#a7001c\">*tên đăng nhập đã tồn tại</h5>';</script>";        
    }

}

if (empty($password)) {
    echo "<script>document.querySelector('.errorpassword').innerHTML='<h5 style=\"color:#a7001c\">*bạn chưa nhập mật khẩu</h5>';</script>";        
}
else if(mb_strlen($password) < 8){
    echo "<script>document.querySelector('.errorpassword').innerHTML='<h5 style=\"color:#a7001c\">*mật khẩu phải có tối thiểu 8 kí tự</h5>';</script>";        
}

if (empty($confirmpassword)) {
    echo "<script>document.querySelector('.errorconfirmpassword').innerHTML='<h5 style=\"color:#a7001c\">*bạn chưa nhập xác nhận mật khẩu</h5>';</script>";        
}
else if(!($password===$confirmpassword)){
    echo "<script>document.querySelector('.errorconfirmpassword').innerHTML='<h5 style=\"color:#a7001c\">*x&#225;c nh&#7853;n m&#7853;t kh&#7849;u ph&#7843;i kh&#7899;p v&#7899;i m&#7853;t kh&#7849;u &#273;&#227; nh&#7853;p</h5>';</script>";        
}
if(empty($sdt)){
    echo "<script>document.querySelector('.errorsdt').innerHTML='<h5 style=\"color:#a7001c\">*bạn chưa nhập số điện thoại</h5>';</script>";        
}
else if(!isValidVietnamesePhoneNumber($sdt)){
    echo "<script>document.querySelector('.errorsdt').innerHTML='<h5 style=\"color:#a7001c\">*số điện thoại không hợp lệ</h5>';</script>";        

}
}
?>
