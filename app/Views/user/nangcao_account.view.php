<?php
if (!(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true)) {
    header('Location: dangnhap.php');
    exit();
}

$conn = Database::connection();
$sqlcheck = "SELECT trangthai FROM taikhoan WHERE username='" . $conn->real_escape_string($_SESSION['username']) . "'";
$resultcheck = $conn->query($sqlcheck);
$rowcheck = $resultcheck ? $resultcheck->fetch_assoc() : null;
if (!$rowcheck || (int)$rowcheck['trangthai'] === 0) {
    header('Location: logout.php');
    exit();
}

if (isset($_GET['fromprice'], $_GET['toprice']) && $_GET['fromprice'] !== '' && $_GET['toprice'] !== '' && (float)$_GET['fromprice'] > (float)$_GET['toprice']) {
    echo "<script>window.addEventListener('load',function(){setTimeout(function(){alert('Khoảng giá không hợp lệ.');},150);});</script>";
}

$categories = [];
$cateResult = $conn->query('SELECT id, ten FROM loai_sanpham WHERE trangthai=1 ORDER BY id ASC');
if ($cateResult && $cateResult->num_rows > 0) {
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
    <title>Tìm kiếm nâng cao</title>
    <link rel="stylesheet" href="./assets/css/advanced-search.css?v=20260331a">
</head>
<body>
  <div class="adv-page">
    <header class="adv-header">
      <a href="index_account.php"><img style="width:200px;height:100px;" src="assets/img/logo.png" alt="logo"></a>
      <a href="index_account.php" class="adv-home">Trang chủ</a>
    </header>

    <main class="adv-main">
      <div class="adv-card">
        <h2>Tìm kiếm nâng cao</h2>
        <form action="search_account.php" method="get" onsubmit="return validateAdvancedSearchAccount();">
          <div class="form-group">
            <label for="name">Tên tranh</label>
            <input type="text" id="name" name="name" value="<?php echo isset($_GET['name']) ? htmlspecialchars($_GET['name']) : ''; ?>">
          </div>
          <div class="form-group">
            <label for="type">Loại tranh</label>
            <select name="type" id="type">
              <option value="">Tất cả</option>
              <?php foreach ($categories as $cate): ?>
              <option value="<?php echo (int)$cate['id']; ?>" <?php echo (isset($_GET['type']) && (int)$_GET['type'] === (int)$cate['id']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($cate['ten']); ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="fromprice">Giá từ</label>
            <input type="number" name="fromprice" id="fromprice" min="0" step="1" value="<?php echo isset($_GET['fromprice']) ? htmlspecialchars($_GET['fromprice']) : ''; ?>">
          </div>
          <div class="form-group">
            <label for="toprice">Đến</label>
            <input type="number" name="toprice" id="toprice" min="0" step="1" value="<?php echo isset($_GET['toprice']) ? htmlspecialchars($_GET['toprice']) : ''; ?>">
          </div>
          <button type="submit">Tìm kiếm</button>
        </form>
      </div>
    </main>
  </div>

  <script>
    function validateAdvancedSearchAccount() {
      var fromEl = document.getElementById('fromprice');
      var toEl = document.getElementById('toprice');
      var fromVal = fromEl.value.trim();
      var toVal = toEl.value.trim();

      if (fromVal !== '' && Number(fromVal) < 0) {
        alert('Giá từ phải lớn hơn hoặc bằng 0.');
        fromEl.focus();
        return false;
      }
      if (toVal !== '' && Number(toVal) < 0) {
        alert('Giá đến phải lớn hơn hoặc bằng 0.');
        toEl.focus();
        return false;
      }
      if (fromVal !== '' && toVal !== '' && Number(fromVal) > Number(toVal)) {
        alert('Khoảng giá không hợp lệ: giá từ phải nhỏ hơn hoặc bằng giá đến.');
        toEl.focus();
        return false;
      }
      return true;
    }
  </script>
</body>
</html>

