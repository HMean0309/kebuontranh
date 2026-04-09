<?php
 if (!(isset($_SESSION['loggedinad']) && $_SESSION['loggedinad'] === true)) {
    // Ng?i d?ng ? ?ng nh?p.
    // Chuyển hướng người dùng đến trang index_account.php
    header("Location: loginad.php");
    // Rất quan trọng: Dừng việc thực thi script ngay sau khi chuyển hướng
    exit(); // Hoặc die();
}
if (isset($_GET['complete'])) {
  echo "<script>        window.addEventListener('load', function() {
    setTimeout(function() {
        // Hiển thị thông báo alert
        alert('đăng nhập thành công');
    },200 );
});</script>";
}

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
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>admin</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="../assets/css/admin-styles.css?v=20260331">
    <link rel="stylesheet" href="../assets/css/admin-ui.css?v=20260331">
</head>
  <body>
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
          <div class="admin-sidebar" style="width:250px">
            <h2>Quản lí đơn hàng</h2>
            <ul>
              <li><a href="./order-management.php">Danh sách đơn hàng</a></li>
            </ul>
          </div>
          <section class="card" style="margin-bottom: 0px;width:100%">
          <form action="order-management.php" method="get">
            <div class="filters" >
              <div class="filters-row">
                <div class="filter-group">
                  <label class="filter-label">lọc</label>
                  <div class="date-range">
                    <div>
                      <label>từ ngày:</label>
                      <input type="date" id="datefrom" name="datefrom" />
                    </div>
                    <div class="date-to">
                      <label>đến ngày:</label>
                      <input type="date" id="dateto" name="dateto" />
                    </div>
                  </div>
                </div>
              </div>

              <div class="filters-row">
                <div class="filter-group">
                  <label class="filter-label">Trạng thái</label>
                  <select id="trangthai" name="trangthai">
                    <option value="">tất cả trạng thái</option>
                    <option value="1">chờ xác nhận</option>
                    <option value="2">đã xác nhận</option>
                    <option value="3">đang giao</option>
                    <option value="4">giao thành công</option>
                    <option value="5">đã hủy</option>
                  </select>
                </div>

                <div class="filter-group">
                  <label class="filter-label">Địa chỉ</label>
                  <input type="text" id="diachi" name="diachi" placeholder="nhập địa chỉ" />
                 
                </div>
                <button style="margin-left: 20px;" type="submit" class="btn">Tìm kiếm</button>
               
              </div>
              
            </div>
            <?php

     if(isset($_GET['trangthai'])&&isset($_GET['diachi'])&&isset($_GET['datefrom'])&&isset($_GET['dateto'])){
     if(!empty($_GET['datefrom'])&&!empty($_GET['dateto'])){
      if($_GET['datefrom']>$_GET['dateto']){
        echo "<script>        window.addEventListener('load', function() {
          setTimeout(function() {
              // Hiển thị thông báo alert
              alert('ngày bắt đầu không được trễ hơn ngày kết thúc');
          },200 );
      });</script>";}
      }
        echo '<script>
        document.getElementById(\'trangthai\').value=\''.$_GET['trangthai'].'\';
        document.getElementById(\'diachi\').value=\''.$_GET['diachi'].'\';
        document.getElementById(\'datefrom\').value=\''.$_GET['datefrom'].'\';
        document.getElementById(\'dateto\').value=\''.$_GET['dateto'].'\';
        </script>';
     }
            ?>
            </form>
            <?php

               // formatToVND removed - use format_vnd() from helpers
          $page=1;
          if(isset($_GET['page'])){
            $page=$_GET['page'];
          }       
          $sql='';
          if(isset($_GET['trangthai'])&&isset($_GET['diachi'])&&isset($_GET['datefrom'])&&isset($_GET['dateto'])){
          // echo'
          // <script> document.getElementById(\'keyword\').value=\''.$_GET['keyword'].'\';
          //         document.getElementById(\'quyen\').value=\''.$_GET['quyen'].'\';
          // </script>
          
          // ';
          if(empty($_GET['dateto'])&&!empty($_GET['datefrom'])){
            $sql = "SELECT donhang.id,username,ngaydat,donhang.diachi,donhang.trangthai FROM donhang INNER JOIN
            taikhoan AS tk      
        ON
            donhang.idkhachhang = tk.id  where donhang.trangthai LIKE '%".$_GET["trangthai"]."%' and DATE(ngaydat) >='".$_GET['datefrom']."' and donhang.diachi COLLATE utf8mb4_unicode_ci LIKE '%".$_GET["diachi"]."%' ORDER BY ngaydat DESC LIMIT 8 OFFSET ".($page-1)*8; 
          }
          if(!empty($_GET['dateto'])&&empty($_GET['datefrom'])){
            $sql = "SELECT donhang.id,username,ngaydat,donhang.diachi,donhang.trangthai FROM donhang INNER JOIN
            taikhoan AS tk      
        ON
            donhang.idkhachhang = tk.id where donhang.trangthai LIKE '%".$_GET["trangthai"]."%' and DATE(ngaydat) <='".$_GET['dateto']."' and donhang.diachi COLLATE utf8mb4_unicode_ci LIKE '%".$_GET["diachi"]."%' ORDER BY ngaydat DESC LIMIT 8 OFFSET ".($page-1)*8; 
          }
          if(!empty($_GET['dateto'])&&!empty($_GET['datefrom'])){
            $sql = "SELECT donhang.id,username,ngaydat,donhang.diachi,donhang.trangthai FROM donhang INNER JOIN
            taikhoan AS tk      
        ON
            donhang.idkhachhang = tk.id where donhang.trangthai LIKE '%".$_GET["trangthai"]."%' and DATE(ngaydat) between '".$_GET['datefrom']."' and '".$_GET['dateto']."' and donhang.diachi COLLATE utf8mb4_unicode_ci LIKE '%".$_GET["diachi"]."%' ORDER BY ngaydat DESC LIMIT 8 OFFSET ".($page-1)*8; 
          }
          if(empty($_GET['dateto'])&&empty($_GET['datefrom'])){
            $sql = "SELECT donhang.id,username,ngaydat,donhang.diachi,donhang.trangthai FROM donhang INNER JOIN
            taikhoan AS tk      
        ON
            donhang.idkhachhang = tk.id where donhang.trangthai LIKE '%".$_GET["trangthai"]."%' and donhang.diachi COLLATE utf8mb4_unicode_ci LIKE '%".$_GET["diachi"]."%' ORDER BY ngaydat DESC LIMIT 8 OFFSET ".($page-1)*8; 
          }
          }
          else{
            $sql = "SELECT donhang.id,username,ngaydat,donhang.diachi,donhang.trangthai FROM donhang INNER JOIN
            taikhoan AS tk      
        ON
            donhang.idkhachhang = tk.id  ORDER BY ngaydat DESC LIMIT 8 OFFSET ".($page-1)*8;
          }
          // echo $sql;
          $result = $conn->query($sql);
          if ($result && $result->num_rows > 0) {
            echo '              <table  >
            <thead>
              <tr>
                <th >Mã đơn hàng</th>
                <th >khách hàng</th>
                <th >ngày đặt</th>
                <th >địa chỉ</th>
                <th >Tổng tiền</th>
                <th >trạng thái</th>
                <th >chi tiết</th>
              </tr>
            </thead>
            <tbody>
            
            ';
            while($row = $result->fetch_assoc()) {
              $sqlcon='select SUM(dongia*sl) as bk from ctdonhang where iddonhang = '.$row['id'].';';
              $resultcon = $conn->query($sqlcon);
              $rowcon = $resultcon->fetch_assoc();
                $trangthai='';
                if($row['trangthai']==1){
                    $trangthai='chờ xác nhận';
                }
                else if($row['trangthai']==2){
                    $trangthai='đã xác nhận';
                }
                else if($row['trangthai']==3){
                  $trangthai='đang giao';
              }
              else if($row['trangthai']==4){
                $trangthai='giao thành công';
            }
            else if($row['trangthai']==5){
              $trangthai='đã hủy';
          }
                echo '
                <tr>
                <td>'.$row['id'].'</td>
                <td>'.$row['username'].'</td>
                <td>'.$row['ngaydat'].'</td>
                <td>'.$row['diachi'].'</td>
                <td>'.format_vnd($rowcon['bk']).'</td>
                <td>'.$trangthai.'</td>
                <td>
                  <a href="./detail-order.php?id='.$row['id'].'" class="btn">Chi tiết</a>
                </td>
              </tr>
                ';
            }
            echo'</tbody>
            </table>
            
            ';
          }
          else{
            echo '<h1 style="color:#a7001c"> Không có đơn hàng nào phù hợp với yêu cầu của bạn.</h1>';
          }
          ?>
            

            <div class="pagination">
            <?php

                  if(isset($_GET['page'])){
                    $parts1 = explode('&page', $string_before_explode, 2);
                    $string_before_explode = $parts1[0];
                  }
                  $sql='';
                  if(isset($_GET['trangthai'])&&isset($_GET['diachi'])&&isset($_GET['datefrom'])&&isset($_GET['dateto'])){
                    // echo'
                    // <script> document.getElementById(\'keyword\').value=\''.$_GET['keyword'].'\';
                    //         document.getElementById(\'quyen\').value=\''.$_GET['quyen'].'\';
                    // </script>
                    
                    // ';
                    if(empty($_GET['dateto'])&&!empty($_GET['datefrom'])){
                      $sql = "SELECT COUNT(*) FROM donhang INNER JOIN
                      taikhoan AS tk      
                  ON
                      donhang.idkhachhang = tk.id  where donhang.trangthai LIKE '%".$_GET["trangthai"]."%' and DATE(ngaydat) >='".$_GET['datefrom']."' and donhang.diachi COLLATE utf8mb4_unicode_ci LIKE '%".$_GET["diachi"]."%' ORDER BY ngaydat DESC"; 
                    }
                    if(!empty($_GET['dateto'])&&empty($_GET['datefrom'])){
                      $sql = "SELECT COUNT(*) FROM donhang INNER JOIN
                      taikhoan AS tk      
                  ON
                      donhang.idkhachhang = tk.id where donhang.trangthai LIKE '%".$_GET["trangthai"]."%' and DATE(ngaydat) <='".$_GET['dateto']."' and donhang.diachi COLLATE utf8mb4_unicode_ci LIKE '%".$_GET["diachi"]."%' ORDER BY ngaydat DESC"; 
                    }
                    if(!empty($_GET['dateto'])&&!empty($_GET['datefrom'])){
                      $sql = "SELECT COUNT(*) FROM donhang INNER JOIN
                      taikhoan AS tk      
                  ON
                      donhang.idkhachhang = tk.id where donhang.trangthai LIKE '%".$_GET["trangthai"]."%' and DATE(ngaydat) between '".$_GET['datefrom']."' and '".$_GET['dateto']."' and donhang.diachi COLLATE utf8mb4_unicode_ci LIKE '%".$_GET["diachi"]."%' ORDER BY ngaydat DESC "; 
                    }
                    if(empty($_GET['dateto'])&&empty($_GET['datefrom'])){
                      $sql = "SELECT COUNT(*) FROM donhang INNER JOIN
                      taikhoan AS tk      
                  ON
                      donhang.idkhachhang = tk.id where donhang.trangthai LIKE '%".$_GET["trangthai"]."%' and donhang.diachi COLLATE utf8mb4_unicode_ci LIKE '%".$_GET["diachi"]."%' ORDER BY ngaydat DESC"; 
                    }
                    }
                    else{
                      $sql = "SELECT COUNT(*) FROM donhang INNER JOIN
                      taikhoan AS tk      
                  ON
                      donhang.idkhachhang = tk.id  ORDER BY ngaydat DESC";
                    }
                  $result = $conn->query($sql);
                  if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $totalProducts = (int)$row['COUNT(*)'];
                    if($totalProducts!==0){
                    $totalpage=ceil($totalProducts/8);
                    for ($i = 0; $i <= $totalpage+1; $i++) {
                      if($i==0){
                        if($page==1){
                          echo'<a class="cay" href="order-management.php?'.$string_before_explode.'&page=1">&laquo;</a>';
                        }
                        else{
                          echo'<a class="cay" href="order-management.php?'.$string_before_explode.'&page='.($page-1).'">&laquo;</a>';
                        }
                      }
                      else if($i==$totalpage+1){
                        if($page==$totalpage){
                          echo'<a class="cay" href="order-management.php?'.$string_before_explode.'&page='.$totalpage.'">&raquo;</a>';
                        }
                        else{
                          echo'<a class="cay" href="order-management.php?'.$string_before_explode.'&page='.($page+1).'">&raquo;</a>';
                        }
                      }
                      else if($i==$page){
                        echo ' <a class="cay" style="background-color: #d10024;color:#fff" href="order-management.php?'.$string_before_explode.'&page='.$i.'" class="active">'.$i.'</a>';
                      }
                      else{
                        echo'<a class="cay" href="order-management.php?'.$string_before_explode.'&page='.$i.'">'.$i.'</a>';
                      }
                    }
                  }
                  } 
        ?>
          </div>
          </section>
        </div>
      </div>
    </main>

    <footer>
      <div class="container">
          <p >Copyright © 2023 KẺ BUÔN TRANH. Ghi rõ nguồn "Kẻ buôn tranh" khi sử dụng thông tin từ trang web này.</p>
      </div>
  </footer>

    <script>
      lucide.createIcons();
    </script>
  </body>
</html>

