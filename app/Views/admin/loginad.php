<?php
if (isset($_GET['complete'])) {
  echo "<script>        window.addEventListener('load', function() {
    setTimeout(function() {
        // Hiển thị thông báo alert
        alert('đăng ký thành công, hãy đăng nhập để có thể mua hàng tại kẻ buôn tranh.');
    },200 );
});</script>";
}
if (isset($_SESSION['loggedinad']) && $_SESSION['loggedinad'] === true) {
   // Ng?i d?ng ? ?ng nh?p.
   // Chuyển hướng người dùng đến trang index_account.php
   header("Location: index.php");

   // Rất quan trọng: Dừng việc thực thi script ngay sau khi chuyển hướng
   exit(); // Hoặc die();
}
$db = new connectDB();
$conn = $db->conn;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
   $username =$_POST["username"] ?? '';
   $password = $_POST['password'] ?? '';
   $sql = "SELECT * FROM taikhoan WHERE username = N'" . $username . "' and matkhau =N'".$password."' and (quyen=1 or quyen=3)";
   // Thực thi câu truy vấn không an toàn
   $result = $conn->query($sql);
   $row = $result->fetch_assoc();
   if ($result && $result->num_rows == 1) {
    if($row['trangthai']==1){
       $_SESSION['loggedinad'] = true; // Đánh dấu trạng thái đã đăng nhập
       $_SESSION['passwordad'] = $password; // Lưu ID người dùng
       $_SESSION['usernamead'] = $username; // Lưu tên đăng nhập
       $_SESSION['quyenad'] = $row['quyen']; // Lưu tên đăng nhập
   echo "<script>        window.addEventListener('load', function() {
       setTimeout(function() {
           // Hiển thị thông báo alert
           alert('đăng nhập thành công');
       },200 );
   });</script>";
   header("Location: index.php?complete=1");}
   else{ 

    echo "<script>        window.addEventListener('load', function() {
        setTimeout(function() {
            // Hiển thị thông báo alert
            alert('tài khoản của bạn đã bị khóa');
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
    <title>kẻ buôn tranh - admin. </title>
    <link rel="stylesheet" href="../assets/css/loginad.css?v=20260331e">
</head>
<body>
    <div class="page-container">
        <header>
            <div class="container">
            <div class="logo">
            <a href="index.php" class="logo-link"><img style="width: 200px;height: 100px;" src="../assets/img/logo.png" alt="logo"></a>
          </div>
                <nav>
                    <ul>
                        <!-- <li><a href="admin.html">Home</a></li> -->
                    </ul>
                </nav>
            </div>
        </header>

        <main>
            <div class="login-container">
                <h2>đăng nhập admin</h2>
                <form action="loginad.php" method="post" onsubmit="return validateDangNhapAdmin();">
                <div class="form-group">
                        <label for="test">Tên đăng nhập</label>
                        <input type="text" value="superadmin" id="username" name="username" required minlength="8" maxlength="50">
                    </div>
                    <div class="form-group errorusername">
                            <!-- <h5 style="color:#a7001c">bạn chưa nhập username</h5> -->
                    </div>
                    <div class="form-group">
                        <label for="password">Mật khẩu</label>
                        <input type="password" value="admin123" id="password" name="password" required minlength="8" maxlength="255">
                    </div>
                    <div class="form-group errormatkhau">
                            <!-- <h5 style="color:#a7001c">bạn chưa nhập username</h5> -->
                    </div>
                    <button type="submit">Đăng nhập</button>
                </form>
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
function validateDangNhapAdmin() {
    var username = document.getElementById('username').value.trim();
    var password = document.getElementById('password').value;
    if (username.length < 8) {
        alert('Ten dang nhap admin phai co toi thieu 8 ky tu.');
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
