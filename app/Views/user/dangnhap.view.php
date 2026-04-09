

<?php
if (isset($_GET['complete'])) {
  echo "<script>        window.addEventListener('load', function() {
    setTimeout(function() {
        // Hiển thị thông báo alert
        alert('&#273;&#259;ng k&#253; th&#224;nh c&#244;ng, h&#227;y &#273;&#259;ng nh&#7853;p &#273;&#7875; c&#243; th&#7875; mua h&#224;ng t&#7841;i k&#7867; bu&#244;n tranh.');
    },200 );
});</script>";
}
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
   // User already logged in.
   // Chuyển hướng người dùng đến trang index_account.php
   header("Location: index_account.php");

   // Rất quan trọng: Dừng việc thực thi script ngay sau khi chuyển hướng
   exit(); // Hoặc die();
}
$conn = Database::connection();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
   $username =$_POST["username"] ?? '';
   $password = $_POST['password'] ?? '';
   $sql = "SELECT * FROM taikhoan WHERE username = N'" . $username . "' and matkhau =N'".$password."' and (quyen=2 or quyen=3)";
   // Execute query
   $result = $conn->query($sql);
   $row = $result->fetch_assoc();
   if ($result && $result->num_rows == 1) {
    if($row['trangthai']==1){
       $_SESSION['loggedin'] = true; // Logged in flag
       $_SESSION['password'] = $password; // Lưu ID người dùng
       $_SESSION['username'] = $username; // Lưu tên đăng nhập
   echo "<script>        window.addEventListener('load', function() {
       setTimeout(function() {
           // Hiển thị thông báo alert
           alert('đăng nhập thành công');
       },200 );
   });</script>";
   header("Location: index_account.php?complete=1");}
   else{
    echo "<script>        window.addEventListener('load', function() {
        setTimeout(function() {
            // Hiển thị thông báo alert
            alert('t&#224;i kho&#7843;n c&#7911;a b&#7841;n &#273;&#227; b&#7883; kh&#243;a');
        },200 );
    });</script>";
   }
   }
   else{
       if (empty($username)) {
       }
       // Nếu không rỗng, kiểm tra độ dài
       else {
           // Kiểm tra nếu chuỗi ít hơn 8 ký tự
           if (mb_strlen($username) < 8) {
           }
           // Nếu không rỗng và không ít hơn 8 ký tự (tức là 8 hoặc nhiều hơn)
       }
       if (empty($password)) {
       }
       // Nếu không rỗng, kiểm tra độ dài
       else {
           // Kiểm tra nếu chuỗi ít hơn 8 ký tự
           if (mb_strlen($password) < 8) {
           }
           // Nếu không rỗng và không ít hơn 8 ký tự (tức là 8 hoặc nhiều hơn)
       }
      echo "<script>        window.addEventListener('load', function() {
           setTimeout(function() {
               // Hiển thị thông báo alert
               alert('đăng nhập thất bại, vui lòng kiểm tra lại tài khoản hoặc mật khẩu');
           },200 );
       });</script>";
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
    <style>*{
      font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
    }</style>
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
                <h2>đăng nhập</h2>
                <form action="dangnhap.php" method="post" onsubmit="return validateDangNhapUser();">
                    <div class="form-group">
                        <label for="test">Tên đăng nhập</label>
                        <input style="font-size:18px;color:#1A4185;" type="text" id="username" name="username" required minlength="8" maxlength="50">
                    </div>
                    <div class="form-group errorusername">
                            <!-- <h5 style="color:#a7001c">bạn chưa nhập username</h5> -->
                    </div>
                    <div class="form-group">
                        <label for="password">Mật khẩu</label>
                        <input style="font-size:18px;color:#1A4185;" type="password" id="password" name="password" required minlength="8" maxlength="255">
                    </div>
                    <div class="form-group errormatkhau">
                            <!-- <h5 style="color:#a7001c">bạn chưa nhập username</h5> -->
                    </div>
                    <button type="submit" >Đăng nhập</button>

                </form>
                <div class="form-footer">
                    <p>chưa có tài khoản? <a href="dangki.php" class="signup-link">đăng ký</a></p>
                </div>
            </div>
        </main>

        <footer>
            <div class="container">
                <p> Copyright © 2023 KẺ BUÔN TRANH. Ghi rõ nguồn "Kẻ buôn tranh" khi sử dụng thông tin từ trang web này.</p>
            </div>
        </footer>
    </div>
</body>
</html>
<script>
function validateDangNhapUser() {
    var username = document.getElementById('username').value.trim();
    var password = document.getElementById('password').value;
    if (username.length < 8) {
        alert('Ten dang nhap phai co toi thieu 8 ky tu.');
        document.getElementById('username').focus();
        return false;
    }
    if (password.length < 8) {
        alert('Mat khau phai co toi thieu 8 ky tu.');
        document.getElementById('password').focus();
        return false;
    }
    return true;
}
</script>
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo"<script>
    document.getElementById('username').value='$username';
    document.getElementById('password').value='$password';
    </script>";
       if (empty($username)) {
        echo "<script>document.querySelector('.errorusername').innerHTML='<h5 style=\"color:#a7001c\">*bạn chưa nhập username</h5>';</script>";        
    }
    // Nếu không rỗng, kiểm tra độ dài
    else {
        // Kiểm tra nếu chuỗi ít hơn 8 ký tự
        if (mb_strlen($username) < 8) {
            echo "<script>document.querySelector('.errorusername').innerHTML='<h5 style=\"color:#a7001c\">*username phải có tối thiểu 8 kí tự</h5>';</script>";        
        }
        // Nếu không rỗng và không ít hơn 8 ký tự (tức là 8 hoặc nhiều hơn)
    }
    if (empty($password)) {
        echo "<script>document.querySelector('.errormatkhau').innerHTML='<h5 style=\"color:#a7001c\">*bạn chưa nhập mật khẩu</h5>';</script>";        
    }
    // Nếu không rỗng, kiểm tra độ dài
    else {
        // Kiểm tra nếu chuỗi ít hơn 8 ký tự
        if (mb_strlen($password) < 8) {
            echo "<script>document.querySelector('.errormatkhau').innerHTML='<h5 style=\"color:#a7001c\">*mật khẩu phải có tối thiểu 8 kí tự</h5>';</script>";        
        }
        // Nếu không rỗng và không ít hơn 8 ký tự (tức là 8 hoặc nhiều hơn)
    }
}
?>

