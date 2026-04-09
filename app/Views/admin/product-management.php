<?php
 if (!(isset($_SESSION['loggedinad']) && $_SESSION['loggedinad'] === true)) {
    // Ng?i d?ng ? ?ng nh?p.
    // Chuyển hướng người dùng đến trang index_account.php
    header("Location: loginad.php");
    // Rất quan trọng: Dừng việc thực thi script ngay sau khi chuyển hướng
    exit(); // Hoặc die();
}
if(!isset($_GET['page'])){
if (isset($_GET['hide'])) {
  echo "<script>        window.addEventListener('load', function() {
    setTimeout(function() {
        // Hiển thị thông báo alert
        alert('Sản phẩm đã được nhập hàng nên không thể xóa hẳn, sản phẩm sẽ bị chuyển thành trạng thái \"ngưng bán\" (bị ẩn)');
    },200 );
});</script>";
}

if (isset($_GET['rmove'])) {
  echo "<script>        window.addEventListener('load', function() {
    setTimeout(function() {
        // Hiển thị thông báo alert
        alert('sản phẩm đã được xóa');
    },200 );
});</script>";
}

if (isset($_GET['add'])) {
  echo "<script>        window.addEventListener('load', function() {
    setTimeout(function() {
        // Hiển thị thông báo alert
        alert('sản phẩm đã được thêm');
    },200 );
});</script>";
}


if (isset($_GET['image'])) {
  echo "<script>        window.addEventListener('load', function() {
    setTimeout(function() {
        // Hiển thị thông báo alert
        alert('đã có lỗi khi thêm ảnh');
    },200 );
});</script>";
}}

$conn = Database::connection();
$string_before_explode='';
$scheme = 'http'; // Mặc định là http
if (isset($_SERVER['REQUEST_SCHEME'])) {
    $scheme = $_SERVER['REQUEST_SCHEME'];
} elseif (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    $scheme = 'https';
}
// 2. Lấy tên máy chủ (domain)
$host = $_SERVER['HTTP_HOST'];

// 3. Lấy đường dẫn và chuỗi truy vấn
$request_uri = $_SERVER['REQUEST_URI'];

// 4. Kết hợp lại để tạo URL đầy đủ
$current_page_url = $scheme . '://' . $host . $request_uri;

// In ra URL của trang hiện tại
$parts_before_explode = explode('?', $current_page_url, 2); // Giới hạn 2 để chỉ tách ở dấu '?' đầu tiên
$string_before_explode = isset($parts_before_explode[1]) ? $parts_before_explode[1] : '';; // Lấy phần tử đầu tiên
if(isset($_GET['name'])){
    $toprice=$_GET['toprice'];
    $fromprice=$_GET['fromprice'];
    if(empty($toprice)||empty($fromprice)||(float)$fromprice<=(float)$toprice){
    }
    else{
        echo "<script>        window.addEventListener('load', function() {
            setTimeout(function() {
                // Hiển thị thông báo alert
                alert('Giá tiền bạn nhập chưa hợp lệ');
            },200 );
        });</script>";
    }
 } 
$categories = [];
$cateResult = $conn->query("SELECT id, ten FROM loai_sanpham WHERE trangthai=1 ORDER BY ten ASC");
if ($cateResult && $cateResult->num_rows > 0) {
  while ($cate = $cateResult->fetch_assoc()) {
    $categories[] = $cate;
  }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin</title>

<script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="../assets/css/admin-styles.css?v=20260331">
    <link rel="stylesheet" href="../assets/css/admin-ui.css?v=20260331">
</head>

<body>
    <div class="page-container">
    <header class="admin-header">
            <div class="container">
            <a href="./index.php"> <img style="width: 200px;height:100px;" src="../assets/img/logo.png" alt="logo"></a>
                <nav>
                    <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
                    <ul>
                        <li><a class="<?php echo ($currentPage === 'index.php') ? 'active' : ''; ?>" href="./index.php">Trang ch&#7911;</a></li>
                        <li><a class="<?php echo in_array($currentPage, ['user-management.php','add-user.php','edit-user.php']) ? 'active' : ''; ?>" href="./user-management.php">Ng&#432;&#7901;i d&#249;ng</a></li>
                        <li><a class="<?php echo in_array($currentPage, ['order-management.php','detail-order.php','detail-invoice.php','Change_order_status.php','customer-invoices.php']) ? 'active' : ''; ?>" href="./order-management.php">&#272;&#417;n h&#224;ng</a></li>
                        <li><a class="<?php echo in_array($currentPage, ['product-management.php','add-product.php','edit-product.php']) ? 'active' : ''; ?>" href="./product-management.php">S&#7843;n ph&#7849;m</a></li>
                        <li><a class="<?php echo ($currentPage === 'category-management.php') ? 'active' : ''; ?>" href="./category-management.php">Danh m&#7909;c</a></li>
                        <li><a class="<?php echo ($currentPage === 'inventory-report.php') ? 'active' : ''; ?>" href="./inventory-report.php">T&#7891;n kho</a></li>
                        <li><a class="<?php echo ($currentPage === 'business_performance.php') ? 'active' : ''; ?>" href="./business_performance.php">Th&#7889;ng k&#234;</a></li>
                        <li><a class="<?php echo in_array($currentPage, ['import-management.php','add-import.php','detail-import.php']) ? 'active' : ''; ?>" href="./import-management.php">Nh&#7853;p h&#224;ng</a></li>
                    </ul>
                </nav>
                <div class="user-info">
                    <div class="user-icon">
                        <i data-lucide="user-circle"></i>
                    </div>
                    <span class="admin-name">Admin: <?php echo $_SESSION['usernamead'] ?></span>
                    <a  href="./logoutad.php" class="logout">&#272;&#259;ng xu&#7845;t</a>
                </div>
            </div>
        </header>
        <main>
            <div class="container">
                <div class="admin-panel">
                    <div class="admin-sidebar">
                        <h2>Quản lí sản phẩm</h2>
                        <ul>
                            <li><a href="./product-management.php">Danh sách sản phẩm</a></li>
                            <li><a href="./add-product.php" class="active">Thêm sản phẩm mới</a></li>

                        </ul>
                    </div>
                    <div class="admin-content">

                            <h2 class="panel-title">Danh sách sản phẩm</h2>
                            <form action="product-management.php" method="get" onsubmit="return validateProductFilter();">
            <div class="filters" >
              <div class="filters-row">
                <div class="filter-group">
                  <label style="margin-left: 0px;" class="filter-label">Khoảng giá:</label>
                  <div class="date-range" >
                    <div>
                      <input type="number" id="fromprice" name="fromprice" />
                    </div>
                    <div >
                      <h5 style="text-align: center;">đến</h5>
                    </div>
                    <div class="date-to" style="margin-left: 0px;">
                      <input type="number" id="toprice" name="toprice" />
                    </div>
                  </div>
                </div>
              </div>

              <div class="filters-row">
                <div class="filter-group">
                  <label class="filter-label">Loại tranh:</label>
                  <select name="type" id="type" style="height:44.8px">
                            <option value="">Tất cả</option>
                            <?php foreach ($categories as $cate): ?>
                            <option value="<?php echo intval($cate['id']); ?>"><?php echo htmlspecialchars($cate['ten']); ?></option>
                            <?php endforeach; ?>
                        </select>
                </div>

                <div class="filter-group">
                  <label class="filter-label">Tên tranh</label>
                  <input type="text" id="name" name="name" placeholder="Nhập tên tranh" >
                 
                </div>
                <button style="margin-left: 20px;" type="submit" class="btn">Tìm kiếm</button>
               
              </div>
              
            </div>
            <?php

                if(isset($_GET['name'])){
                        echo"<script> 
                        document.getElementById('type').value='".$_GET['type']."';
                        document.getElementById('name').value='".$_GET['name']."';
                        document.getElementById('fromprice').value='".$_GET['fromprice']."';
                        document.getElementById('toprice').value='".$_GET['toprice']."';
                        </script>";
                    } ?>
            </form>
            <?php

          // formatToVND removed - use format_vnd() from helpers
          $page=1;
          if(isset($_GET['page'])){
            $page=$_GET['page'];
          }       
          $sql='';
          if(isset($_GET['type'])&&isset($_GET['fromprice'])&&isset($_GET['toprice'])){
            $fromprice=$_GET['fromprice'];
            if (empty($fromprice)) {
              $fromprice = 0;
            }
            $toprice=$_GET['toprice'];
            if (empty($toprice)) {
              $toprice = 10000000000;
            }
          $typeId = isset($_GET["type"]) && $_GET["type"] !== '' ? intval($_GET["type"]) : 0;
          $sql = "SELECT t.id,t.ten,COALESCE(l.ten,t.loai) AS loai,t.gia,t.imgurl,t.trangthai,t.soluong,t.gia_von,t.loinhuan
          FROM tranh t
          LEFT JOIN loai_sanpham l ON l.id=t.loai_id
          WHERE t.gia between ".$fromprice." and ".$toprice."
          AND t.ten COLLATE utf8mb4_unicode_ci LIKE '%".$_GET["name"]."%'" . ($typeId > 0 ? " AND t.loai_id=".$typeId : "") . "
          ORDER BY t.id DESC LIMIT 9 OFFSET ".($page-1)*9;
          }
          else{
            $sql = "SELECT t.id,t.ten,COALESCE(l.ten,t.loai) AS loai,t.gia,t.imgurl,t.trangthai,t.soluong,t.gia_von,t.loinhuan
            FROM tranh t
            LEFT JOIN loai_sanpham l ON l.id=t.loai_id
            ORDER BY t.id DESC LIMIT 9 OFFSET ".($page-1)*9;
   
          }
          $result = $conn->query($sql);
          if ($result && $result->num_rows > 0) {
            echo'<table class="product-table">
            <thead>
                <tr>
                    <th>Mã</th>
                    <th>tên sản phẩm</th>
                    <th>ảnh</th>
                    <th>loại tranh</th>
                    <th>số lượng</th>
                    <th>giá nhập</th>
                    <th>% lợi nhuận</th>
                    <th>giá bán</th>
                    <th>trạng thái</th>
                    <th style="width:70px">Action</th>
                </tr>
            </thead>
            <tbody>';
            while($row = $result->fetch_assoc()) {
                $trangthai='';
                if($row['trangthai']==1){
                    $trangthai='Đang bán';
                }
                else if($row['trangthai']==0){
                    $trangthai='Ngưng bán(bị ẩn)';
                }
                echo'
                <tr>
                <td>'.htmlspecialchars($row['id']).'</td>
                <td>'.htmlspecialchars($row['ten']).'</td>
                <td><img src="../assets/img/'.htmlspecialchars($row['imgurl']).'" alt="" class="product-image"></td>
                <td>'.htmlspecialchars($row['loai']).'</td>
                <td>'.htmlspecialchars($row['soluong']).'</td>
                <td>'.format_vnd(htmlspecialchars($row['gia_von'])).'</td>
                <td>'.htmlspecialchars($row['loinhuan']).'%</td>
                <td>'.format_vnd(htmlspecialchars($row['gia'])).'</td>
                <td>'.$trangthai.'</td>
                <td><a  href="edit-product.php?pid='.htmlspecialchars($row['id']).'" class="action-btn">Sửa</a>
                <a  onclick="removepd('.htmlspecialchars($row['id']).')" class="action-btn-remove">Xóa</a>
                </td>
                </tr>';
            }
            echo '</tbody>
            </table>';
          }
          else{
            echo '<h1 style="color:#a7001c"> Không có sản phẩm nào phù hợp với yêu cầu của bạn.</h1>';
          }
          ?>

                            <div class="pagination">
                            <?php

                  if(isset($_GET['page'])){
                    $parts1 = explode('&page', $string_before_explode, 2);
                    $string_before_explode = $parts1[0];
                  }
                  $sql='';
                  if(isset($_GET['type'])){
                    $fromprice=$_GET['fromprice'];
                    if (empty($fromprice)) {
                      $fromprice = 0;
                    }
                    $toprice=$_GET['toprice'];
                    if (empty($toprice)) {
                      $toprice = 10000000000;
                    }
                  $typeId = isset($_GET["type"]) && $_GET["type"] !== '' ? intval($_GET["type"]) : 0;
                  $sql = "SELECT COUNT(*) AS total FROM tranh where gia between ".$fromprice." and ".$toprice." and ten COLLATE utf8mb4_unicode_ci LIKE '%".$_GET["name"]."%'" . ($typeId > 0 ? " AND loai_id=".$typeId : "") . " ;";
                  }
                  else{
                    $sql = "SELECT COUNT(*) AS total FROM tranh ;";
           
                  }
                  $result = $conn->query($sql);
                  if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $totalProducts = (int)$row['total'];
                    if($totalProducts!==0){
                    $totalpage=ceil($totalProducts/9);
                    for ($i = 0; $i <= $totalpage+1; $i++) {
                      if($i==0){
                        if($page==1){
                          echo'<a class="cay" href="product-management.php?'.$string_before_explode.'&page=1">&laquo;</a>';
                        }
                        else{
                          echo'<a class="cay" href="product-management.php?'.$string_before_explode.'&page='.($page-1).'">&laquo;</a>';
                        }
                      }
                      else if($i==$totalpage+1){
                        if($page==$totalpage){
                          echo'<a class="cay" href="product-management.php?'.$string_before_explode.'&page='.$totalpage.'">&raquo;</a>';
                        }
                        else{
                          echo'<a class="cay" href="product-management.php?'.$string_before_explode.'&page='.($page+1).'">&raquo;</a>';
                        }
                      }
                      else if($i==$page){
                        echo ' <a class="cay" style="background-color: #d10024;color:#fff" href="product-management.php?'.$string_before_explode.'&page='.$i.'" class="active">'.$i.'</a>';
                      }
                      else{
                        echo'<a class="cay" href="product-management.php?'.$string_before_explode.'&page='.$i.'">'.$i.'</a>';
                      }
                    }
                  }
                  } 
        ?>
                        </section>
                    </div>
                </div>
            </div>
        </main>
                  
        <footer>
            <div class="container">
                <p >Copyright © 2023 KẺ BUÔN TRANH. Ghi rõ nguồn "Kẻ buôn tranh" khi sử dụng thông tin từ trang web này.</p>
            </div>
        </footer>
    </div>
    <script src="../assets/js/popup.js"></script>
    <script>
        lucide.createIcons();
        function validateProductFilter() {
          var fromEl = document.getElementById('fromprice');
          var toEl = document.getElementById('toprice');
          var fromVal = fromEl.value.trim();
          var toVal = toEl.value.trim();
          if (fromVal !== '' && toVal !== '' && Number(fromVal) > Number(toVal)) {
            alert('Khoảng giá không hợp lệ: giả từ phải nhỏ hơn hoặc bằng giá đến.');
            toEl.focus();
            return false;
          }
          return true;
        }
    </script>
</body>
</html>
