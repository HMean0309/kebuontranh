<?php
 if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    // User already logged in.
    // Chuyển hướng người dùng đến trang index_account.php
    header("Location: index_account.php");
    // Rất quan trọng: Dừng việc thực thi script ngay sau khi chuyển hướng
    exit(); // Hoặc die();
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
        $sql ="INSERT INTO taikhoan (id,name,diachi,username, matkhau, quyen, trangthai,sdt) VALUES ($max,N'$name',N'$diachi',N'$username', N'$password', 2, 1,'$sdt');";
        $result = $conn->query($sql);
        header("Location: dangnhap.php?complete=1");
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kẻ buôn tranh.</title>
    <link rel="stylesheet" href="./assets/css/login.css">
</head>
<body>
    <div class="page-container">
        <header>
            <div class="container">
                <a href="index.php">
                    <img style="width: 200px;height: 100px;" src="assets/img/logo.png" alt="logo"></a>
                <nav>
                    <ul>
                        <li><a href="index.php">Trang chủ</a></li>
                    </ul>
                </nav>
            </div>
        </header>

        <main>
            <div class="login-container">
                <h2>Đăng ký</h2>
                <form action="dangki.php" method="post" onsubmit="return validateDangKy();">
                <div class="form-group">
                        <label for="email">Họ và tên</label>
                        <input style="font-size:18px;color:#1A4185;" type="text" id="name" name="name" required minlength="2" maxlength="100">
                    </div>
                    <div class="form-group errorname">
                            <!-- <h5 style="color:#a7001c">bạn chưa nhập username</h5> -->
                    </div>
                    <div class="form-group">
                        <label for="email">Tên đăng nhập (tối thiểu 8 kí tự)</label>
                        <input style="font-size:18px;color:#1A4185;" type="text" id="username" name="username" required minlength="8" maxlength="50">
                    </div>
                    <div class="form-group errorusername">
                            <!-- <h5 style="color:#a7001c">bạn chưa nhập username</h5> -->
                    </div>
                    <div class="form-group">
                        <label for="password">Mật khẩu (tối thiểu 8 kí tự)</label>
                        <input style="font-size:18px;color:#1A4185;" type="password" id="password" name="password" required minlength="8" maxlength="255">
                    </div>
                    <div class="form-group errorpassword">
                            <!-- <h5 style="color:#a7001c">bạn chưa nhập username</h5> -->
                    </div>
                     <div class="form-group">
                        <label for="password">Xác nhận mật khẩu</label>
                        <input style="font-size:18px;color:#1A4185;" type="password" id="confirmpassword" name="confirmpassword" required minlength="8" maxlength="255">
                    </div>
                    <div class="form-group errorconfirmpassword">
                            <!-- <h5 style="color:#a7001c">bạn chưa nhập username</h5> -->
                    </div>
                    <div class="form-group">
                        <label for="full_dc">Địa chỉ</label>
                        <input style="font-size:18px;color:#1A4185;" type="text" name="full_dc" id="full_dc" required minlength="5" maxlength="255">
                    </div>
                    <div class="form-group errordiachi">
                            <!-- <h5 style="color:#a7001c">bạn chưa nhập username</h5> -->
                    </div>
                    <div class="form-group">
                        <label for="full_dc">Số điện thoại</label>
                        <input style="font-size:18px;color:#1A4185;" type="text" name="sdt" id="sdt" required pattern="^(0[35789]\\d{8}|\\+84[35789]\\d{8})$" maxlength="12">
                    </div>
                    <div class="form-group errorsdt">
                            <!-- <h5 style="color:#a7001c">bạn chưa nhập username</h5> -->
                    </div>
                    <button type="submit">Đăng ký</button>

                </form>
                <div class="form-footer">
                    <p>&#272;&#227; c&#243; t&#224;i kho&#7843;n? <a href="dangnhap.php" class="signup-link">&#273;&#259;ng nh&#7853;p</a></p>
                </div>
            </div>
        </main>

        <footer>
            <div class="container">
                <p>Copyright © 2023 KẺ BUÔN TRANH. Ghi rõ nguồn "Kẻ buôn tranh" khi sử dụng thông tin từ trang web này.</p>
            </div>
        </footer>
    </div>
</body>
</html>
<script>
function validateDangKy() {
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
        echo "<script>document.querySelector('.errorusername').innerHTML='<h5 style=\"color:#a7001c\">*t&#234;n &#273;&#259;ng nh&#7853;p &#273;&#227; t&#7891;n t&#7841;i</h5>';</script>";        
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

