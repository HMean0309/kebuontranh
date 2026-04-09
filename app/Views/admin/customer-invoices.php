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
if(!isset($_GET['cusid'])||!isset($_GET['dateto'])||!isset($_GET['datefrom'])){
    header("Location: index.php");
}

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
$chitiet='';
$sql="select username from taikhoan where id=".$_GET['cusid'].";";
$result = $conn->query($sql);
if ($result && $result->num_rows == 0) {
  header("Location: index.php");
}
else{
  $chitiet = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>kẻ buôn tranh</title>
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
    <body>    
        <main>
            <div class="container">
                <table class="customer-info">
                    <tr>
                        <td>những hóa đơn liên quan đến khách hàng: <?php echo $chitiet['username'] ?></td>
                    </tr>
            </table>
           
            <div class="admin-panel">
            <?php

               // formatToVND removed - use format_vnd() from helpers
          $page=1;
          if(isset($_GET['page'])){
            $page=$_GET['page'];
          }       
          $sql='';
          if(empty($_GET['dateto'])&&!empty($_GET['datefrom'])){
            $sql = "SELECT donhang.id,username,ngaydat,donhang.diachi,donhang.trangthai FROM donhang INNER JOIN
            taikhoan AS tk      
        ON
            donhang.idkhachhang = tk.id  where donhang.trangthai=4 and  DATE(ngaydat) >='".$_GET['datefrom']."' and tk.id=".$_GET['cusid']."  ORDER BY ngaydat DESC LIMIT 8 OFFSET ".($page-1)*8;  
          }
          if(!empty($_GET['dateto'])&&empty($_GET['datefrom'])){
            $sql = "SELECT donhang.id,username,ngaydat,donhang.diachi,donhang.trangthai FROM donhang INNER JOIN
            taikhoan AS tk      
        ON
            donhang.idkhachhang = tk.id where donhang.trangthai=4 and  DATE(ngaydat) <='".$_GET['dateto']."' and tk.id=".$_GET['cusid']." ORDER BY ngaydat DESC LIMIT 8 OFFSET ".($page-1)*8; 
          }
          if(!empty($_GET['dateto'])&&!empty($_GET['datefrom'])){
            $sql = "SELECT donhang.id,username,ngaydat,donhang.diachi,donhang.trangthai FROM donhang INNER JOIN
            taikhoan AS tk      
        ON
            donhang.idkhachhang = tk.id where donhang.trangthai=4 and  DATE(ngaydat) between '".$_GET['datefrom']."' and '".$_GET['dateto']."' and tk.id=".$_GET['cusid']." ORDER BY ngaydat DESC LIMIT 8 OFFSET ".($page-1)*8;  
          }
          if(empty($_GET['dateto'])&&empty($_GET['datefrom'])){
            $sql = "SELECT donhang.id,username,ngaydat,donhang.diachi,donhang.trangthai FROM donhang INNER JOIN
            taikhoan AS tk      
        ON
            donhang.idkhachhang = tk.id where donhang.trangthai=4 and tk.id=".$_GET['cusid']." ORDER BY ngaydat DESC LIMIT 8 OFFSET ".($page-1)*8;  
          }
    
       
          $result = $conn->query($sql);
          if ($result && $result->num_rows > 0) {
            echo '        <table class="invoice-table">
            <thead>
                <tr>
                    <th style="color: #d10024;">mã hóa đơn</th>
                    <th style="color: #d10024;">ngày đặt</th>
                    <th style="color: #d10024;">tổng tiền</th>
                    <th style="color: #d10024;">chi tiết</th>
                </tr>
            </thead>
            <tbody>
            
            ';
            while($row = $result->fetch_assoc()) {
              $sqlcon='select SUM(dongia*sl) as bk from ctdonhang where iddonhang = '.$row['id'].';';
              $resultcon = $conn->query($sqlcon);
              $rowcon = $resultcon->fetch_assoc();
               
                echo '
                <tr>
                <td>'.$row['id'].'</td>
                <td>'.$row['ngaydat'].'</td>
                <td>'.format_vnd($rowcon['bk']).'</td>
                <td>
                    <div class="invoice-actions">
                        <a href="detail-invoice.php?id='.$row['id'].'" class="btn">chi tiết</a>
                    </div>
                </td>
            </tr>
               
                ';
            }
            echo'</tbody>
            </table>
            
            ';
          }
          else{
            echo '<h1 style="color:#a7001c"> Không có thống kê nào phù hợp với yêu cầu của bạn.</h1>';
          }
          ?>


            </div>
            </div>
            <div class="pagination">
            <?php

                  if(isset($_GET['page'])){
                    $parts1 = explode('&page', $string_before_explode, 2);
                    $string_before_explode = $parts1[0];
                  }
                  $sql='';
                    // echo'
                    // <script> document.getElementById(\'keyword\').value=\''.$_GET['keyword'].'\';
                    //         document.getElementById(\'quyen\').value=\''.$_GET['quyen'].'\';
                    // </script>
                    
                    // ';
                    if(empty($_GET['dateto'])&&!empty($_GET['datefrom'])){
                      $sql = "SELECT COUNT(*) FROM donhang INNER JOIN
                      taikhoan AS tk      
                  ON
                      donhang.idkhachhang = tk.id  where donhang.trangthai=4 and  DATE(ngaydat) >='".$_GET['datefrom']."' and tk.id=".$_GET['cusid']."  ORDER BY ngaydat DESC";  
                    }
                    if(!empty($_GET['dateto'])&&empty($_GET['datefrom'])){
                        $sql = "SELECT COUNT(*) FROM donhang INNER JOIN
                        taikhoan AS tk      
                    ON
                        donhang.idkhachhang = tk.id where donhang.trangthai=4 and  DATE(ngaydat) <='".$_GET['dateto']."' and tk.id=".$_GET['cusid']." ORDER BY ngaydat DESC";
                    }
                    if(!empty($_GET['dateto'])&&!empty($_GET['datefrom'])){
                        $sql = "SELECT COUNT(*) FROM donhang INNER JOIN
                        taikhoan AS tk      
                    ON
                        donhang.idkhachhang = tk.id where donhang.trangthai=4 and  DATE(ngaydat) between '".$_GET['datefrom']."' and '".$_GET['dateto']."' and tk.id=".$_GET['cusid']." ORDER BY ngaydat DESC";
                    }
                    if(empty($_GET['dateto'])&&empty($_GET['datefrom'])){
                        $sql = "SELECT COUNT(*) FROM donhang INNER JOIN
                        taikhoan AS tk      
                    ON
                        donhang.idkhachhang = tk.id where donhang.trangthai=4 and tk.id=".$_GET['cusid']." ORDER BY ngaydat DESC"; 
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
                          echo'<a class="cay" href="customer-invoices.php?'.$string_before_explode.'&page=1">&laquo;</a>';
                        }
                        else{
                          echo'<a class="cay" href="customer-invoices.php?'.$string_before_explode.'&page='.($page-1).'">&laquo;</a>';
                        }
                      }
                      else if($i==$totalpage+1){
                        if($page==$totalpage){
                          echo'<a class="cay" href="customer-invoices.php?'.$string_before_explode.'&page='.$totalpage.'">&raquo;</a>';
                        }
                        else{
                          echo'<a class="cay" href="customer-invoices.php?'.$string_before_explode.'&page='.($page+1).'">&raquo;</a>';
                        }
                      }
                      else if($i==$page){
                        echo ' <a class="cay" style="background-color: #d10024;color:#fff" href="customer-invoices.php?'.$string_before_explode.'&page='.$i.'" class="active">'.$i.'</a>';
                      }
                      else{
                        echo'<a class="cay" href="customer-invoices.php?'.$string_before_explode.'&page='.$i.'">'.$i.'</a>';
                      }
                    }
                  }
                  } 
        ?>
            </div>
            </div>
        </main>
        <footer style="background-color: #FBBF49;">
            <div class="container" style="background-color: #FBBF49; color: #1A4185;">
                <p>Copyright © 2023 KẺ BUÔN TRANH. Ghi rõ nguồn "Kẻ buôn tranh" khi sử dụng thông tin từ trang web này.</p>
            </div>
        </footer>
    </body>
    </html>

