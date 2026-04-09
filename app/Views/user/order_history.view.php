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
$username = $conn->real_escape_string($_SESSION['username']);
$resUser = $conn->query("SELECT id, trangthai FROM taikhoan WHERE username='$username' LIMIT 1");
$user = $resUser ? $resUser->fetch_assoc() : null;
if (!$user || (int)$user['trangthai'] === 0) {
    header('Location: logout.php');
    exit();
}

// formatToVND removed - use format_vnd() from helpers

$status = isset($_GET['trangthai']) ? (int)$_GET['trangthai'] : 0;
if ($status < 1 || $status > 5) {
    $status = 0;
}
$dateFrom = trim($_GET['datefrom'] ?? '');
$dateTo = trim($_GET['dateto'] ?? '');
if ($dateFrom !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) $dateFrom = '';
if ($dateTo !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) $dateTo = '';

$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 5;
$offset = ($page - 1) * $limit;

$where = " WHERE idkhachhang = " . (int)$user['id'];
if ($status > 0) $where .= " AND trangthai = $status";
if ($dateFrom !== '') $where .= " AND DATE(ngaydat) >= '" . $conn->real_escape_string($dateFrom) . "'";
if ($dateTo !== '') $where .= " AND DATE(ngaydat) <= '" . $conn->real_escape_string($dateTo) . "'";

$countSql = "SELECT COUNT(*) AS total FROM donhang" . $where;
$countRes = $conn->query($countSql);
$total = $countRes ? (int)$countRes->fetch_assoc()['total'] : 0;
$totalPage = max(1, (int)ceil($total / $limit));
if ($page > $totalPage) {
    $page = $totalPage;
    $offset = ($page - 1) * $limit;
}

$sql = "SELECT * FROM donhang $where ORDER BY ngaydat DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử mua hàng</title>
    <link rel="stylesheet" href="./assets/css/styles.css?v=20260331b">
    <link rel="stylesheet" href="./assets/css/order_history.css?v=20260331b">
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
    <div class="order-history-container">
      <h1 class="page-title">Lịch sử mua hàng</h1>

      <form action="order_history.php" method="get" class="order-filters">
        <div class="filter-tabs">
          <span style="margin-top:6px;color:#c9d3e6;">Trạng thái đơn hàng:</span>
          <select style="height:38px;width:170px" name="trangthai" id="trangthai">
            <option value="0" <?php echo $status === 0 ? 'selected' : ''; ?>>Tất cả</option>
            <option value="1" <?php echo $status === 1 ? 'selected' : ''; ?>>Chờ xác nhận</option>
            <option value="2" <?php echo $status === 2 ? 'selected' : ''; ?>>Đã xác nhận</option>
            <option value="3" <?php echo $status === 3 ? 'selected' : ''; ?>>Đang giao</option>
            <option value="4" <?php echo $status === 4 ? 'selected' : ''; ?>>Giao thành công</option>
            <option value="5" <?php echo $status === 5 ? 'selected' : ''; ?>>Đã hủy</option>
          </select>
        </div>
        <div class="date-filter">
          <input type="date" name="datefrom" class="date-input" value="<?php echo htmlspecialchars($dateFrom); ?>">
          <span style="color:#c9d3e6;">đến</span>
          <input type="date" name="dateto" class="date-input" value="<?php echo htmlspecialchars($dateTo); ?>">
        </div>
        <button type="submit" class="details-btnn">Lọc</button>
      </form>

      <?php if ($result && $result->num_rows > 0): ?>
      <div class="order-table">
        <table>
          <thead>
            <tr>
              <th>Mã</th>
              <th>Ngày đặt</th>
              <th>Phương thức</th>
              <th>Trạng thái</th>
              <th>Tổng tiền</th>
              <th>Chi tiết</th>
            </tr>
          </thead>
          <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <?php

              $statusText = 'Không xác định';
              if ((int)$row['trangthai'] === 1) $statusText = 'Chờ xác nhận';
              if ((int)$row['trangthai'] === 2) $statusText = 'Đã xác nhận';
              if ((int)$row['trangthai'] === 3) $statusText = 'Đang giao';
              if ((int)$row['trangthai'] === 4) $statusText = 'Giao thành công';
              if ((int)$row['trangthai'] === 5) $statusText = 'Đã hủy';

              $sumRes = $conn->query("SELECT SUM(dongia*sl) AS tong FROM ctdonhang WHERE iddonhang=" . (int)$row['id']);
              $sum = $sumRes ? (float)$sumRes->fetch_assoc()['tong'] : 0;
            ?>
            <tr>
              <td><?php echo (int)$row['id']; ?></td>
              <td><?php echo htmlspecialchars(substr((string)$row['ngaydat'], 0, 10)); ?></td>
              <td><?php echo htmlspecialchars((string)$row['phuongthuc']); ?></td>
              <td><?php echo $statusText; ?></td>
              <td><?php echo format_vnd($sum); ?></td>
              <td><a href="order_id_history.php?dhid=<?php echo (int)$row['id']; ?>" class="details-btn">Chi tiết</a></td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
      <?php else: ?>
        <h2 style="color:#ffb3b3">Không có đơn hàng phù hợp với bộ lọc.</h2>
      <?php endif; ?>

      <div class="pagination" style="margin-right:240px">
        <?php

        $queryBase = [
          'trangthai' => $status,
          'datefrom' => $dateFrom,
          'dateto' => $dateTo
        ];
        $prev = max(1, $page - 1);
        $next = min($totalPage, $page + 1);

        echo '<a class="cay" href="order_history.php?' . http_build_query(array_merge($queryBase, ['page' => $prev])) . '">&laquo;</a>';
        for ($i = 1; $i <= $totalPage; $i++) {
            $active = $i === $page ? ' style="background-color:#1f4a8a;color:#fff"' : '';
            echo '<a class="cay"' . $active . ' href="order_history.php?' . http_build_query(array_merge($queryBase, ['page' => $i])) . '">' . $i . '</a>';
        }
        echo '<a class="cay" href="order_history.php?' . http_build_query(array_merge($queryBase, ['page' => $next])) . '">&raquo;</a>';
        ?>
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


