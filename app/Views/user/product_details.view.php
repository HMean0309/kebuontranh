<?php
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header('Location: index_account.php');
    exit();
}
if (!isset($_GET['pid'])) {
    header('Location: index.php');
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
$pid = (int)$_GET['pid'];
$stmt = $conn->prepare('SELECT id, ten, loai, mota, imgurl, gia, soluong, trangthai FROM tranh WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $pid);
$stmt->execute();
$result = $stmt->get_result();
$row = $result ? $result->fetch_assoc() : null;
$stmt->close();

if (!$row || (int)$row['trangthai'] !== 1) {
    header('Location: index.php');
    exit();
}

$tonKho = max(0, (int)$row['soluong']);
$isOut = $tonKho <= 0;

// formatToVND removed - use format_vnd() from helpers
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kẻ Buôn Tranh</title>
    <link rel="stylesheet" href="./assets/css/product_details.css">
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
              <span class="name">Đăng nhập / Đăng ký</span>
            </a>
            <div class="login-dropdown">
              <a href="dangnhap.php" class="login-option">Đăng nhập</a>
              <a href="dangki.php" class="login-option">Đăng ký</a>
            </div>
          </div>
        </div>
      </div>
      <div class="main-header">
        <div class="container">
          <div class="logo">
            <a href="index.php" class="logo-link"><img style="width:200px;height:100px;" src="assets/img/logo.png" alt="logo"></a>
          </div>
          <div class="search-bar">
            <input type="text" style="color:#1A4185;" id="tenTranhInput" placeholder="nhập tên tranh ở đây">
            <div onclick="search()" class="search-button">tìm kiếm</div>
          </div>
          <div class="search-bar1">
            <a href="nangcao.php" class="search-button">Tìm kiếm nâng cao</a>
          </div>
        </div>
      </div>
      <nav>
        <div class="container">
          <ul>
            <li><a href="index.php">Trang chủ</a></li>
            <?php foreach ($categories as $category): ?>
              <li><a href="phanloai.php?cid=<?php echo (int)$category['id']; ?>"><?php echo htmlspecialchars(mb_convert_case((string)$category['ten'], MB_CASE_TITLE, 'UTF-8')); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </nav>
    </header>

    <main>
      <div class="container">
        <div class="product-content">
          <div class="product-details">
            <div class="product-image">
              <img src="./assets/img/<?php echo htmlspecialchars($row['imgurl']); ?>" alt="<?php echo htmlspecialchars($row['ten']); ?>">
            </div>
            <div class="product-info">
              <h1 style="color:#1A4185"><?php echo htmlspecialchars($row['ten']); ?></h1>
              <p class="category"><?php echo htmlspecialchars($row['loai']); ?></p>
              <p class="price"><?php echo format_vnd((string)$row['gia']); ?></p>
              <p class="stock-line <?php echo $isOut ? 'out' : 'in'; ?>">
                <?php echo $isOut ? 'Trạng thái: Hết hàng' : ('Trạng thái: Còn ' . $tonKho . ' sản phẩm'); ?>
              </p>
              <p class="description" style="color:#1A4185;"><?php echo nl2br(htmlspecialchars($row['mota'])); ?></p>
              <div class="quantity-selector">
                <button onclick="minus()" class="quantity-btn minus" <?php echo $isOut ? 'disabled' : ''; ?>>-</button>
                <input type="number" id="number" value="<?php echo $isOut ? '0' : '1'; ?>" min="1" max="<?php echo $isOut ? '0' : $tonKho; ?>" class="quantity-input" readonly>
                <button onclick="plus()" class="quantity-btn plus" <?php echo $isOut ? 'disabled' : ''; ?>>+</button>
              </div>
              <?php if ($isOut): ?>
                <button class="add-to-cart disabled-btn" type="button" disabled>Hết hàng</button>
              <?php else: ?>
                <button class="add-to-cart" type="button" onclick="alert('Vui lòng đăng nhập để mua hàng.');">Đăng nhập để mua</button>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </main>

    <footer>
      <div class="container">
        <p>Copyright © 2026 Kẻ BUÔN TRANH.</p>
      </div>
    </footer>
    <script src="./assets/js/popup.js"></script>
</body>
</html>

