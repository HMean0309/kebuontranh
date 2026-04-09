<?php
if (!(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true)) {
    header('Location: dangnhap.php');
    exit();
}

$conn = Database::connection();
$sqlCheck = "SELECT trangthai FROM taikhoan WHERE username='" . $conn->real_escape_string($_SESSION['username']) . "'";
$resultCheck = $conn->query($sqlCheck);
$rowCheck = $resultCheck ? $resultCheck->fetch_assoc() : null;
if (!$rowCheck || (int)$rowCheck['trangthai'] === 0) {
    header('Location: logout.php');
    exit();
}

if (isset($_GET['complete'])) {
    echo "<script>window.addEventListener('load',function(){setTimeout(function(){alert('Đăng nhập thành công');},200);});</script>";
}

// formatToVND removed - use format_vnd() from helpers

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * 9;
$sql = "SELECT id, ten, loai, gia, imgurl, soluong FROM tranh WHERE trangthai = 1 ORDER BY gia DESC LIMIT 9 OFFSET $offset";
$result = $conn->query($sql);

$totalResult = $conn->query("SELECT COUNT(*) AS total FROM tranh WHERE trangthai = 1");
$totalRow = $totalResult ? $totalResult->fetch_assoc() : ['total' => 0];
$totalProducts = (int)$totalRow['total'];
$totalPage = max(1, (int)ceil($totalProducts / 9));

$categories = [];
$cateResult = $conn->query("SELECT id, ten FROM loai_sanpham WHERE trangthai = 1 ORDER BY id ASC");
if ($cateResult) {
    while ($cate = $cateResult->fetch_assoc()) {
        $categories[] = $cate;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kẻ Buôn Tranh</title>
    <link rel="stylesheet" href="./assets/css/styles.css">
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
        <div class="filter-sidebar">
          <h2 style="color:#a7001c">Kẻ buôn tranh</h2>
          <h4>Không gian triển lãm online với bảng màu dịu, dễ theo dõi và dễ chọn tranh phù hợp.</h4>
          <h2 style="color:#a7001c">Điểm nhấn</h2>
          <h4>Bộ sưu tập đa dạng, cập nhật liên tục và quy trình đặt hàng rõ ràng.</h4>
        </div>
        <section class="product-grid">
          <?php

          if ($result && $result->num_rows > 0) {
              $num = 1;
              while ($row = $result->fetch_assoc()) {
                  $tonKho = max(0, (int)$row['soluong']);
                  $isOut = $tonKho <= 0;
                  $tenJs = htmlspecialchars($row['ten'], ENT_QUOTES, 'UTF-8');

                  if ($num === 1 || $num === 4 || $num === 7) {
                      echo '<div class="product-row">';
                  }

                  echo '<div class="product-card' . ($isOut ? ' product-out' : '') . '">
                      <a href="product_details_account.php?pid=' . (int)$row['id'] . '" class="product-image">
                        <img src="assets/img/' . htmlspecialchars($row['imgurl']) . '" alt="' . htmlspecialchars($row['ten']) . '">
                      </a>
                      <h3 style="color:#1A4185">' . htmlspecialchars($row['ten']) . '</h3>
                      <p class="product-type">' . htmlspecialchars($row['loai']) . '</p>
                      <span class="price">' . format_vnd((string)$row['gia']) . '</span>
                      <span class="stock-badge ' . ($isOut ? 'out' : 'in') . '">' . ($isOut ? 'Hết hàng' : ('Còn ' . $tonKho)) . '</span>';

                  if ($isOut) {
                      echo '<button class="btn btn-disabled" type="button" disabled>Hết hàng</button>';
                  } else {
                      echo '<a onclick="themVaoGioHang(' . (int)$row['id'] . ',\'1\',\'' . $tenJs . '\')" class="btn">Thêm vào giỏ hàng</a>';
                  }

                  echo '</div>';

                  if ($num === 3 || $num === 6 || $num === 9) {
                      echo '</div>';
                  }

                  $num++;
              }
              $remainder = ($num - 1) % 3;
              if ($remainder !== 0) {
                  echo '</div>';
              }
          }
          ?>
        </section>
      </div>
      <div class="pagination">
        <?php

        $prevPage = max(1, $page - 1);
        $nextPage = min($totalPage, $page + 1);
        echo '<a class="cay" href="index_account.php?page=' . $prevPage . '">&laquo;</a>';
        for ($i = 1; $i <= $totalPage; $i++) {
            $active = $i === $page ? ' style="background-color:#1f4a8a;color:#fff"' : '';
            echo '<a class="cay"' . $active . ' href="index_account.php?page=' . $i . '">' . $i . '</a>';
        }
        echo '<a class="cay" href="index_account.php?page=' . $nextPage . '">&raquo;</a>';
        ?>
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

