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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Mahiru Shop</title>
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
        <div class="container admin-panel" style="
        border-left-width: 0px;
        padding-left: 0px;
        padding-right: 0px;
    ">
            <div class="admin-sidebar">
                
                <h2>thống kê</h2>
                <ul>
                        <li><a href="./business_performance.php">top khách hàng</a></li>
                      
                </ul>
            </div>
            <section class="admin-content">
                <div style="display: flex; gap: 20px;">
                    <!-- Revenue Chart -->
                    <div style="flex: 1; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
                        <h3 style="color: #b91c1c;">Biểu đồ doanh thu</h3>
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
                
                <h3 style="color: #b91c1c; margin-top: 30px;">Top 5 sản phẩm bán chạy</h3>
                <?php

                $bs_sql = "SELECT tranh.ten, SUM(ctdonhang.sl) as total_sold 
                           FROM ctdonhang 
                           JOIN tranh ON ctdonhang.idtranh = tranh.id 
                           JOIN donhang ON ctdonhang.iddonhang = donhang.id 
                           WHERE donhang.trangthai = 4 
                           GROUP BY tranh.id 
                           ORDER BY total_sold DESC 
                           LIMIT 5";
                $bs_result = $conn->query($bs_sql);
                if ($bs_result && $bs_result->num_rows > 0) {
                    echo '<table class="table-wrapper">
                        <thead>
                            <tr>
                                <th>Top</th>
                                <th>Sản phẩm</th>
                                <th>Số lượng bán</th>
                            </tr>
                        </thead>
                        <tbody>';
                    $k = 1;
                    while($row = $bs_result->fetch_assoc()) {
                        echo '<tr>
                            <td>'.$k++.'</td>
                            <td>'.$row['ten'].'</td>
                            <td>'.$row['total_sold'].'</td>
                        </tr>';
                    }
                    echo '</tbody></table>';
                } else {
                    echo '<p>Chưa có dữ liệu bán hàng.</p>';
                }
                ?>

                <h3 style="color: #b91c1c; margin-top: 30px;">Thống kê top 5 khách hàng</h3>
                <form action="business_performance.php" method="get">
                <div class="filters">
                    <div class="filters-row">
                      <div class="filter-group">
                        <label class="filter-label"></label>
                        <div class="date-range">
                          <div>
                            <label>từ ngày</label>
                            <input type="date" id="datefrom" name="datefrom" />
                          </div>
                          <div class="date-to">
                            <label>đến ngày</label>
                            <input type="date" id="dateto" name="dateto" />
                          </div>
                        </div>
                    </div>
      
                    <?php

     if(isset($_GET['datefrom'])&&isset($_GET['dateto'])){
        if(!empty($_GET['datefrom'])&&!empty($_GET['dateto'])){
      if($_GET['datefrom']>$_GET['dateto']){
        echo "<script>        window.addEventListener('load', function() {
          setTimeout(function() {
              // Hiển thị thông báo alert
              alert('ngày bắt đầu không được trễ hơn ngày kết thúc');
          },200 );
      });</script>";
      }}
        echo '<script>
        document.getElementById(\'datefrom\').value=\''.$_GET['datefrom'].'\';
        document.getElementById(\'dateto\').value=\''.$_GET['dateto'].'\';
        </script>';
     }
            ?>
      
                    <button type="submit" class="btn">tìm kiếm</button>
                      </div>
                    </div>
                    </form>
                    <?php

               // formatToVND removed - use format_vnd() from helpers
          $page=1;
          if(isset($_GET['page'])){
            $page=$_GET['page'];
          }       
          $sql='';
          if(isset($_GET['datefrom'])&&isset($_GET['dateto'])){
          // echo'
          // <script> document.getElementById(\'keyword\').value=\''.$_GET['keyword'].'\';
          //         document.getElementById(\'quyen\').value=\''.$_GET['quyen'].'\';
          // </script>
          
          // ';
          if(empty($_GET['dateto'])&&!empty($_GET['datefrom'])){
            $sql = "SELECT
            SUM(dongia*sl),username,taikhoan.id
        FROM
            ctdonhang
        JOIN donhang
            ON ctdonhang.iddonhang=donhang.id
        JOIN taikhoan
            ON taikhoan.id = donhang.idkhachhang  where donhang.trangthai=4 and DATE(ngaydat) >='".$_GET['datefrom']."' Group by username,taikhoan.id ORDER BY SUM(dongia*sl) DESC limit 5;"  ;
          }
          if(!empty($_GET['dateto'])&&empty($_GET['datefrom'])){
            $sql = "SELECT
            SUM(dongia*sl),username,taikhoan.id
        FROM
            ctdonhang
        JOIN donhang
            ON ctdonhang.iddonhang=donhang.id
        JOIN taikhoan
            ON taikhoan.id = donhang.idkhachhang  where donhang.trangthai=4 and DATE(ngaydat) <='".$_GET['dateto']."' Group by username,taikhoan.id ORDER BY SUM(dongia*sl) DESC limit 5;" ;
          }
          if(!empty($_GET['dateto'])&&!empty($_GET['datefrom'])){
            $sql = "SELECT
            SUM(dongia*sl),username,taikhoan.id
        FROM
            ctdonhang
        JOIN donhang
            ON ctdonhang.iddonhang=donhang.id
        JOIN taikhoan
            ON taikhoan.id = donhang.idkhachhang  where donhang.trangthai=4 and DATE(ngaydat) between '".$_GET['datefrom']."' and '".$_GET['dateto']."' Group by username,taikhoan.id ORDER BY SUM(dongia*sl) DESC limit 5;"; 
          }
          if(empty($_GET['dateto'])&&empty($_GET['datefrom'])){
            $sql = "SELECT
            SUM(dongia*sl),username,taikhoan.id
        FROM
            ctdonhang
        JOIN donhang
            ON ctdonhang.iddonhang=donhang.id
        JOIN taikhoan
            ON taikhoan.id = donhang.idkhachhang
        where donhang.trangthai=4
        Group by username,taikhoan.id ORDER BY
            SUM(dongia * sl) DESC limit 5;"; 
          }
          }
          else{
            $sql = "SELECT
            SUM(dongia*sl),username,taikhoan.id
        FROM
            ctdonhang
        JOIN donhang
            ON ctdonhang.iddonhang=donhang.id
        JOIN taikhoan
            ON taikhoan.id = donhang.idkhachhang
        where donhang.trangthai=4
        Group by username,taikhoan.id ORDER BY
            SUM(dongia * sl) DESC limit 5;";
          }
          // echo $sql;
          $result = $conn->query($sql);
          if ($result && $result->num_rows > 0) {
            echo '         
            <table class="table-wrapper">
    <thead>
    <tr>
    <th>TOP</th>
    <th>khách hàng</th>
    <th>doanh thu</th>
    <th>xem hóa đơn</th>
</tr>
</thead>
<tbody>
            ';
            $datefrom=''; $dateto='';
            if(isset($_GET['datefrom'])&&isset($_GET['dateto'])){
                $datefrom=$_GET['datefrom'];
                $dateto=$_GET['dateto'];
            }
            $num=1;
            while($row = $result->fetch_assoc()) {
                
                echo '
                <tr>
                <td>'.$num.'</td>
                <td>'.$row['username'].'</td>
                <td>'.format_vnd($row['SUM(dongia*sl)']).'</td>
                <td><a href="./customer-invoices.php?cusid='.$row['id'].'&dateto='.$dateto.'&datefrom='.$datefrom.'" class="btn">xem hóa đơn</a></td>
            </tr>
                ';$num=$num+1;
            }
            echo' </tbody>
            </table>
            ';
          }
          else{
            echo '<h1 style="color:#a7001c"> Không có thống kê nào phù hợp với yêu cầu của bạn.</h1>';
          }
          ?>
            </section>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <?php

    // Prepare data for Chart
    $chart_sql = "SELECT * FROM (
                      SELECT DATE_FORMAT(ngaydat, '%Y-%m-%d') as date, SUM(dongia*sl) as revenue 
                      FROM ctdonhang 
                      JOIN donhang ON ctdonhang.iddonhang = donhang.id 
                      WHERE donhang.trangthai = 4 
                      GROUP BY DATE_FORMAT(ngaydat, '%Y-%m-%d') 
                      ORDER BY date DESC 
                      LIMIT 30
                  ) as sub 
                  ORDER BY date ASC";
    $chart_res = $conn->query($chart_sql);
    $dates = [];
    $revenues = [];
    while($r = $chart_res->fetch_assoc()) {
        $dates[] = $r['date'];
        $revenues[] = $r['revenue'];
    }
    ?>
    <script>
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($dates); ?>,
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: <?php echo json_encode($revenues); ?>,
                    borderColor: '#1A4185',
                    backgroundColor: 'rgba(26, 65, 133, 0.2)',
                    borderWidth: 2,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Biểu đồ doanh thu theo ngày'
                    }
                }
            }
        });
    </script>
        </div>
    </main>
</body>
<script>
    lucide.createIcons();
</script>
<footer style="background-color: #FBBF49;">
    <div class="container" style="background-color: #FBBF49; color: #1A4185;">
        <p>Copyright © 2023 KẺ BUÔN TRANH. Ghi rõ nguồn "Kẻ buôn tranh" khi sử dụng thông tin từ trang web này.</p>
    </div>
</footer>
</html>

