<?php
if (!(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true)) {
    header("Location: dangnhap.php");
    exit();
}

if (isset($_GET['complete'])) {
    echo "<script>window.addEventListener('load', function() { setTimeout(function() { alert('đăng nhập thành công'); }, 200); });</script>";
}

if (!isset($_GET['cid'])) {
    header("Location: index_account.php");
    exit();
}

$cid = (int)$_GET['cid'];
if ($cid <= 0) {
    header("Location: index_account.php");
    exit();
}
$conn = Database::connection();
$sqlcheck = "SELECT trangthai FROM taikhoan WHERE username='" . $conn->real_escape_string($_SESSION['username']) . "'";
$resultcheck = $conn->query($sqlcheck);
$rowcheck = $resultcheck ? $resultcheck->fetch_assoc() : null;
if (!$rowcheck || (int)$rowcheck['trangthai'] === 0) {
    header("Location: logout.php");
    exit();
}

$categories = [];
$categoryStmt = $conn->prepare("SELECT id, ten FROM loai_sanpham WHERE trangthai = 1 ORDER BY id ASC");
$categoryStmt->execute();
$categoryResult = $categoryStmt->get_result();
while ($row = $categoryResult->fetch_assoc()) {
    $categories[] = $row;
}
$categoryStmt->close();

$selectedCategoryName = null;
foreach ($categories as $category) {
    if ((int)$category['id'] === $cid) {
        $selectedCategoryName = $category['ten'];
        break;
    }
}

if ($selectedCategoryName === null) {
    header("Location: index_account.php");
    exit();
}

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}
$limit = 9;
$offset = ($page - 1) * $limit;

// formatToVND removed - use format_vnd() from helpers
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>kẻ buôn tranh</title>
    <link rel="stylesheet" href="./assets/css/styles.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
    />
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
              <span class="name"></span>
              <?php echo "<script>document.querySelector('.name').innerHTML='" . htmlspecialchars($_SESSION['username']) . "';</script>"; ?>
            </a>
            <div class="login-dropdown">
              <a href="logout.php" class="login-option" style="text-align: center;">Đăng xuất</a>
              <a href="account-info.php" class="login-option" style="width: 153px;">Thông tin tài khoản</a>
              <a href="order_history.php" class="login-option" style="width: 153px;">Lịch sử mua hàng</a>
            </div>
          </div>
        </div>
      </div>
      <div class="main-header">
        <div class="container">
          <div class="logo">
            <a href="index_account.php" class="logo-link"><img style="width: 200px;height:100px;" src="assets/img/logo.png" alt="logo"></a>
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
          <h2 style="color:#a7001c"><?php echo htmlspecialchars(mb_convert_case((string)$selectedCategoryName, MB_CASE_TITLE, 'UTF-8')); ?></h2>
          <h4>Danh mục tranh được tải động từ cơ sở dữ liệu.</h4>
        </div>
        <section class="product-grid">
          <div class="product-categories"></div>
          <?php

          $sql = "SELECT t.id, t.ten, COALESCE(l.ten, t.loai) AS loai, t.gia, t.imgurl, t.soluong
                  FROM tranh t
                  LEFT JOIN loai_sanpham l ON l.id = t.loai_id
                  WHERE t.trangthai = 1 AND t.loai_id = ?
                  ORDER BY t.gia DESC
                  LIMIT ? OFFSET ?";
          $stmt = $conn->prepare($sql);
          $stmt->bind_param("iii", $cid, $limit, $offset);
          $stmt->execute();
          $result = $stmt->get_result();

          if ($result && $result->num_rows > 0) {
              $num = 1;
              while ($row = $result->fetch_assoc()) {
                  $tonKho = max(0, (int)$row['soluong']);
                  $isOut = $tonKho <= 0;
                  $tenJs = htmlspecialchars((string)$row['ten'], ENT_QUOTES, 'UTF-8');

                  if ($num === 1 || $num === 4 || $num === 7) {
                      echo '<div class="product-row">';
                  }

                  echo '<div class="product-card' . ($isOut ? ' product-out' : '') . '">
                    <a href="product_details_account.php?pid=' . (int)$row['id'] . '" class="product-image">
                      <img src="assets/img/' . htmlspecialchars((string)$row['imgurl']) . '" alt="' . htmlspecialchars((string)$row['ten']) . '" />
                    </a>
                    <h3 style="color:#1A4185">' . htmlspecialchars((string)$row['ten']) . '</h3>
                    <p class="product-type">' . htmlspecialchars((string)$row['loai']) . '</p>
                    <span class="price">' . format_vnd((string)$row['gia']) . '</span>
                    <span class="stock-badge ' . ($isOut ? 'out' : 'in') . '">' . ($isOut ? 'Hết hàng' : ('Còn ' . $tonKho)) . '</span>';

                  if ($isOut) {
                      echo '<button class="btn btn-disabled" type="button" disabled>Hết hàng</button>';
                  } else {
                      echo '<a onclick="themVaoGioHang(' . (int)$row['id'] . ',\'1\',\'' . $tenJs . '\')" class="btn">thêm vào giỏ hàng</a>';
                  }

                  echo '</div>';

                  if ($num === 3 || $num === 6 || $num === 9) {
                      echo '</div>';
                  }

                  $num++;
              }
              if (($num - 1) % 3 !== 0) {
                  echo '</div>';
              }
          }
          $stmt->close();
          ?>
        </section>
      </div>
      <div class="pagination">
      <?php

      $countSql = "SELECT COUNT(*) AS total FROM tranh WHERE trangthai = 1 AND loai_id = ?";
      $countStmt = $conn->prepare($countSql);
      $countStmt->bind_param("i", $cid);
      $countStmt->execute();
      $countResult = $countStmt->get_result();
      if ($countResult && $countResult->num_rows > 0) {
          $row = $countResult->fetch_assoc();
          $totalProducts = (int)$row['total'];
          $totalpage = max(1, (int)ceil($totalProducts / $limit));
          for ($i = 0; $i <= $totalpage + 1; $i++) {
              if ($i == 0) {
                  if ($page == 1) {
                      echo '<a class="cay" href="category_account.php?cid=' . $cid . '&page=1">&laquo;</a>';
                  } else {
                      echo '<a class="cay" href="category_account.php?cid=' . $cid . '&page=' . ($page - 1) . '">&laquo;</a>';
                  }
              } elseif ($i == $totalpage + 1) {
                  if ($page >= $totalpage) {
                      echo '<a class="cay" href="category_account.php?cid=' . $cid . '&page=' . $totalpage . '">&raquo;</a>';
                  } else {
                      echo '<a class="cay" href="category_account.php?cid=' . $cid . '&page=' . ($page + 1) . '">&raquo;</a>';
                  }
              } elseif ($i == $page) {
                  echo '<a class="cay" style="background-color: #d10024;color:#fff" href="category_account.php?cid=' . $cid . '&page=' . $i . '">' . $i . '</a>';
              } else {
                  echo '<a class="cay" href="category_account.php?cid=' . $cid . '&page=' . $i . '">' . $i . '</a>';
              }
          }
      }
      $countStmt->close();
      $conn->close();
      ?>
      </div>
    </main>

    <footer>
      <div class="container">
        <p>Copyright © 2023 KẺ BUÔN TRANH.</p>
      </div>
    </footer>
    <script src="./assets/js/cart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  </body>
</html>

