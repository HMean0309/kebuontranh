<?php
if (!(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true)) {
    header('Location: dangnhap.php');
    exit();
}

$conn = Database::connection();
$username = $conn->real_escape_string($_SESSION['username']);
$sqlUser = "SELECT id, name, username, diachi, sdt, trangthai FROM taikhoan WHERE username='$username' LIMIT 1";
$resultUser = $conn->query($sqlUser);
$user = $resultUser ? $resultUser->fetch_assoc() : null;
if (!$user || (int)$user['trangthai'] === 0) {
    header('Location: logout.php');
    exit();
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $diachi = trim($_POST['diachi'] ?? '');
    $sdt = trim($_POST['sdt'] ?? '');

    if ($name === '' || mb_strlen($name) < 2) {
        $error = 'Họ và tên phải từ 2 ký tự.';
    } elseif ($diachi === '') {
        $error = 'Địa chỉ không được để trống.';
    } elseif (!preg_match('/^(0[35789][0-9]{8}|\+84[35789][0-9]{8})$/', preg_replace('/[\s\-.()]/', '', $sdt))) {
        $error = 'Số điện thoại không hợp lệ.';
    } else {
        $stmt = $conn->prepare('UPDATE taikhoan SET name = ?, diachi = ?, sdt = ? WHERE id = ?');
        $id = (int)$user['id'];
        $stmt->bind_param('sssi', $name, $diachi, $sdt, $id);
        if ($stmt->execute()) {
            $message = 'Cập nhật thông tin thành công.';
            $user['name'] = $name;
            $user['diachi'] = $diachi;
            $user['sdt'] = $sdt;
        } else {
            $error = 'Không thể cập nhật thông tin.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin tài khoản</title>
    <link rel="stylesheet" href="./assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
</head>
<body>
<header>
  <div class="top-bar">
    <div class="container">
      <div class="contact-info">
        <span><i class="fas fa-phone"></i> 0909246319 -----</span>
        <span><i class="fas fa-envelope"></i> kebuontranh@gmail.com ----- </span>
        <span><i class="fas fa-map-marker-alt"></i> 123/23 hòa bình</span>
      </div>
      <div class="user-actions">
        <a class="login-link">
          <i class="fas fa-user"></i>
          <span class="name"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
        </a>
        <div class="login-dropdown">
          <a href="logout.php" class="login-option" style="text-align:center;">Đăng xuất</a>
          <a href="account-info.php" class="login-option" style="width:153px;">Thông tin tài khoản</a>
          <a href="order_history.php" class="login-option" style="width:153px;">Lịch sử mua hàng</a>
        </div>
      </div>
    </div>
  </div>
  <div class="main-header">
    <div class="container">
      <div class="logo">
        <a href="index_account.php" class="logo-link"><img style="width:200px;height:100px;" src="assets/img/logo.png" alt="logo"></a>
      </div>
      <div class="search-bar1">
        <a href="index_account.php" class="search-button">Về trang chủ</a>
      </div>
      <div class="user-menu">
        <a href="cart.php" class="icon"><i class="fas fa-shopping-cart"></i></a>
      </div>
    </div>
  </div>
</header>

<main>
  <div class="container" style="display:block;max-width:860px;margin:24px auto;">
    <div style="background:#2b3245;border:1px solid #3c4760;border-radius:10px;padding:24px;">
      <h2 style="margin-top:0;color:#e8eef9;">Thông tin tài khoản</h2>

      <?php if ($message !== ''): ?>
        <div style="margin-bottom:12px;padding:10px;border-radius:8px;background:#204636;color:#9ae6be;"><?php echo htmlspecialchars($message); ?></div>
      <?php endif; ?>
      <?php if ($error !== ''): ?>
        <div style="margin-bottom:12px;padding:10px;border-radius:8px;background:#4b252a;color:#ffb3b3;"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form method="post">
        <div style="display:grid;grid-template-columns:1fr;gap:12px;">
          <label style="color:#c9d3e6;">Tên đăng nhập
            <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled style="width:100%;padding:10px;border-radius:8px;border:1px solid #3f4a63;background:#1f2430;color:#aeb8c9;">
          </label>
          <label style="color:#c9d3e6;">Họ và tên
            <input type="text" name="name" required value="<?php echo htmlspecialchars($user['name']); ?>" style="width:100%;padding:10px;border-radius:8px;border:1px solid #3f4a63;background:#1f2430;color:#e5ebf5;">
          </label>
          <label style="color:#c9d3e6;">Địa chỉ
            <input type="text" name="diachi" required value="<?php echo htmlspecialchars($user['diachi']); ?>" style="width:100%;padding:10px;border-radius:8px;border:1px solid #3f4a63;background:#1f2430;color:#e5ebf5;">
          </label>
          <label style="color:#c9d3e6;">Số điện thoại
            <input type="text" name="sdt" required value="<?php echo htmlspecialchars($user['sdt']); ?>" style="width:100%;padding:10px;border-radius:8px;border:1px solid #3f4a63;background:#1f2430;color:#e5ebf5;">
          </label>
          <div style="display:flex;gap:10px;">
            <button type="submit" style="padding:10px 16px;border:none;border-radius:8px;background:#1f4a8a;color:#fff;cursor:pointer;">Lưu thay đổi</button>
            <a href="checkout.php" style="padding:10px 16px;border-radius:8px;background:#37445c;color:#fff;">Đến thanh toán</a>
          </div>
        </div>
      </form>
    </div>
  </div>
</main>

<footer>
  <div class="container">
    <p>Copyright © 2026 Kẻ BUÔN TRANH.</p>
  </div>
</footer>
</body>
</html>

