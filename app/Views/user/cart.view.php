<?php
if (!(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true)) {
    header('Location: dangnhap.php');
    exit();
}

$conn = Database::connection();

$categories = [];
$cateResult = $conn->query("SELECT id, ten FROM loai_sanpham WHERE trangthai = 1 ORDER BY id ASC");
if ($cateResult) {
    while ($cate = $cateResult->fetch_assoc()) {
        $categories[] = $cate;
    }
}
$sqlCheck = "SELECT trangthai FROM taikhoan WHERE username='" . $conn->real_escape_string($_SESSION['username']) . "'";
$resultCheck = $conn->query($sqlCheck);
$rowCheck = $resultCheck ? $resultCheck->fetch_assoc() : null;
if (!$rowCheck || (int)$rowCheck['trangthai'] === 0) {
    header('Location: logout.php');
    exit();
}

// formatToVND removed - use format_vnd() from helpers

$cart = isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? $_SESSION['cart'] : [];
$errorMessage = '';
if (isset($_SESSION['cart_error'])) {
    $errorMessage = (string)$_SESSION['cart_error'];
    unset($_SESSION['cart_error']);
}

$productData = [];
if (!empty($cart)) {
    $ids = array_map('intval', array_keys($cart));
    $ids = array_filter($ids, function ($id) {
        return $id > 0;
    });

    if (!empty($ids)) {
        $sql = 'SELECT id, ten, loai, imgurl, gia, soluong, trangthai FROM tranh WHERE id IN (' . implode(',', $ids) . ')';
        $result = $conn->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $productData[(int)$row['id']] = $row;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kẻ Buôn Tranh - Giỏ hàng</title>
    <link rel="stylesheet" href="./assets/css/styles.css?v=20260331b">
    <link rel="stylesheet" href="./assets/css/cart.css?v=20260331b">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>
<header>
  <div class="top-bar">
    <div class="container">
      <div class="contact-info">
        <span><i class="fas fa-phone"></i> 0909246319 -----</span>
        <span><i class="fas fa-envelope"></i> kebuontranh@gmail.com -----</span>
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
      <?php if (!empty($cart)): ?>
      <div class="cart-container">
        <h1 class="page-title">Giỏ hàng</h1>
        <?php if ($errorMessage !== ''): ?>
          <div class="cart-alert"><?php echo htmlspecialchars($errorMessage); ?></div>
        <?php endif; ?>
        <form id="checkout" action="checkout.php" method="post">
        <?php

          $coTheThanhToan = false;
          echo '<div class="cart-items">
              <table class="cart-table">
                <thead>
                  <tr>
                    <th>Sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Tổng</th>
                    <th>Xóa</th>
                    <th>Chọn</th>
                  </tr>
                </thead>
                <tbody>';

          foreach ($cart as $maSanPham => $item) {
              $id = (int)$maSanPham;
              if (!isset($productData[$id])) {
                  unset($_SESSION['cart'][$id]);
                  continue;
              }

              $sp = $productData[$id];
              $tonKho = max(0, (int)$sp['soluong']);
              $trangThai = (int)$sp['trangthai'];
              $soLuongTrongGio = max(1, (int)$item['so_luong']);
              $coBan = ($trangThai === 1 && $tonKho > 0);

              if (!$coBan) {
                  $soLuongHopLe = 0;
                  unset($_SESSION['cart'][$id]);
              } else {
                  $soLuongHopLe = min($soLuongTrongGio, $tonKho);
                  if ($soLuongHopLe !== $soLuongTrongGio) {
                      $_SESSION['cart'][$id]['so_luong'] = $soLuongHopLe;
                  }
              }

              $tong = (float)$sp['gia'] * $soLuongHopLe;
              $coTheThanhToan = $coTheThanhToan || $coBan;

              echo '<tr' . ($coBan ? '' : ' class="row-out-stock"') . '>
                    <td>
                      <img src="./assets/img/' . htmlspecialchars($sp['imgurl']) . '" alt="img" class="cart-item-image">
                      <div class="product-info">
                        <h3>' . htmlspecialchars($sp['ten']) . '</h3>
                        <p>' . htmlspecialchars($sp['loai']) . '</p>
                        <p class="stock-note ' . ($coBan ? 'in' : 'out') . '">' . ($coBan ? ('Còn ' . $tonKho) : 'Hết hàng') . '</p>
                      </div>
                    </td>
                    <td id="price' . $id . '">' . format_vnd((string)$sp['gia']) . '</td>
                    <td style="width:170px">';

              if ($coBan) {
                  echo '<button type="button" onclick="minuss(\'' . $id . '\')" class="quantity-btn minus">-</button>
                        <input type="number" id="' . $id . '" min="1" max="' . $tonKho . '" value="' . $soLuongHopLe . '" class="quantity-input" readonly>
                        <button type="button" onclick="pluss(\'' . $id . '\')" class="quantity-btn plus">+</button>';
              } else {
                  echo '<button type="button" class="quantity-btn minus" disabled>-</button>
                        <input type="number" id="' . $id . '" min="0" max="0" value="0" class="quantity-input" readonly>
                        <button type="button" class="quantity-btn plus" disabled>+</button>';
              }

              echo '</td>
                    <td id="totalprice' . $id . '">' . format_vnd((string)$tong) . '</td>
                    <td><button onclick="removecart(\'' . $id . '\')" type="button" class="remove-btn">Xóa</button></td>
                    <td>';

              if ($coBan) {
                  echo '<input style="width:20px;height:20px" type="checkbox" name="tranhcheck[]" value="' . $id . '" checked>';
              } else {
                  echo '<input style="width:20px;height:20px" type="checkbox" disabled>';
              }

              echo '</td></tr>';
          }

          echo '</tbody></table></div>';

          if ($coTheThanhToan) {
              echo '<button type="submit" class="checkout-btn">Thanh toán</button>';
          } else {
              echo '<button type="button" class="checkout-btn disabled-btn" disabled>Không có sản phẩm hợp lệ để thanh toán</button>';
          }
        ?>
        </form>
      </div>
      <?php else: ?>
      <div style="max-width:520px;margin:20px auto;text-align:center;padding:34px 20px;border:1px dashed #3f4a63;border-radius:10px;background:#252c3c;">
        <h2 style="margin:0 0 8px;color:#e8eef9;">Giỏ hàng đang trống</h2>
        <p style="margin:0 0 18px;color:#b6c0d2;">Bạn chưa có sản phẩm nào trong giỏ hàng.</p>
        <a href="index_account.php" class="checkout-btn" style="display:inline-block;width:auto;padding:10px 18px;margin-top:0;">Tiếp tục mua sắm</a>
      </div>
      <?php endif; ?>
  </div>
</main>

<footer>
  <div class="container">
    <p>Copyright © 2026 Kẻ BUÔN TRANH.</p>
  </div>
</footer>
<script src="./assets/js/cart.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>

