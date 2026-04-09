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
if(!isset($_GET['cusid'])){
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
            <a href="./index.php"> <img style="width: 200px;height:100px;" src="../assets/img/logo.png" alt="logo"></a>                <nav>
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
                        <h2>Quản lý người dùng</h2>
                        <ul>
                            <li><a class="active" href="./user-management.php">Danh sách người dùng</a></li>
                            <li><a href="./add-user.php">Thêm người dùng mới</a></li>
                        </ul>
                    </div>
                    <?php

                     $sql = "SELECT * FROM taikhoan where id=".$_GET['cusid'].";";
                     $result = $conn->query($sql);
                     $row='';
                     if ($result && $result->num_rows > 0) {
                       $row = $result->fetch_assoc();
                     }
                    ?>
                    <div class="admin-content">
                        <div id="edit-user-form">
                            <h3 class="panel-title">Chỉnh sửa thông tin người dùng</h3>
                            <?php if($row['quyen']==1){
                                echo'
                                <h4 style="color:#d10024">*Bạn không thể chỉnh sửa tài khoản Admin tổng</h4>
                                <form class="user-form">
                                <div class="form-group">
                                    <label for="edit-email">Tên đăng nhập</label>
                                    <input type="email" id="edit-email" name="edit-email" value="'.$row['username'].'" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="edit-email">Họ và tên</label>
                                    <input type="text" id="edit-name" name="edit-name" value="'.$row['name'].'" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="edit-role">Ph&#226;n quy&#7873;n:</label>
                                    <select id="edit-role" name="edit-role" readonly>
                                        <option value="admin">Admin tổng</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="full_dc">Địa chỉ</label>
                                    <input type="text" name="diachi" placeholder="Địa chỉ cụ thể" value="'.$row['diachi'] .'" readonly>

                                </div>
                                <div class="form-group">
                                    <label for="full_dc">Số điện thoại</label>
                                    <input type="phone" name="sdt" placeholder="Địa chỉ cụ thể" value="'.$row['sdt'].'" readonly>

                                </div>
                                <div class="form-actions">

                                    <a href="user-management.php" class="btn btn-secondary">Quay lại</a>                                    <!-- <button type="submit" onclick="myFunction()" class="action-btn" style="background-color: green; color: white;">thay đổi</button>
                                    <script>
                                        function myFunction() {
                                  alert("thay đổi thành công");
                                }
                                     </script>
                                    <a href="user-management.html" onclick="del()" class="action-btn" style="background-color: red; color: white;">xóa</a>

                            <script>
                              function del() {
                                const confirmation = confirm("bạn có chắc chắn muốn xóa");
                                if (confirmation) {
                                  alert("xóa thành công");
                                } else {
                                  alert("hủy xóa");
                                }
                              }
                            </script> -->
                                </div>
                            </form>
                                ';
                            } else if($row['quyen']==3){
                                if($_SESSION['quyenad']==3){
                                    echo'
                                    <h4 style="color:#d10024">*Bạn không thể chỉnh sửa tài khoản Admin</h4>
                                    <form class="user-form">
                                    <div class="form-group">
                                        <label for="edit-email">Tên đăng nhập</label>
                                        <input type="email" id="edit-email" name="edit-email" value="'.$row['username'].'" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="edit-email">Họ và tên</label>
                                        <input type="text" id="edit-name" name="edit-name" value="'.$row['name'].'" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="edit-role">Ph&#226;n quy&#7873;n:</label>
                                        <select id="edit-role" name="edit-role" readonly>
                                            <option value="admin">Admin</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="full_dc">Địa chỉ</label>
                                        <input type="text" name="diachi" placeholder="Địa chỉ cụ thể" value="'.$row['diachi'] .'" readonly>
    
                                    </div>
                                    <div class="form-group">
                                        <label for="full_dc">Số điện thoại</label>
                                        <input type="phone" name="sdt" placeholder="Địa chỉ cụ thể" value="'.$row['sdt'].'" readonly>
    
                                    </div>
                                    <div class="form-actions">
    
                                        <a href="user-management.php" class="btn btn-secondary">Quay lại</a>                                    <!-- <button type="submit" onclick="myFunction()" class="action-btn" style="background-color: green; color: white;">thay đổi</button>
                                        <script>
                                            function myFunction() {
                                      alert("thay đổi thành công");
                                    }
                                         </script>
                                        <a href="user-management.html" onclick="del()" class="action-btn" style="background-color: red; color: white;">xóa</a>
    
                                <script>
                                  function del() {
                                    const confirmation = confirm("bạn có chắc chắn muốn xóa");
                                    if (confirmation) {
                                      alert("xóa thành công");
                                    } else {
                                      alert("hủy xóa");
                                    }
                                  }
                                </script> -->
                                    </div>
                                </form>
                                    ';
                                }else{
                                    $state='';
                                    if($row['trangthai']==1){
                                        $state='<label for="edit-role">Trạng thái:</label>
                                        <select id="edit-state" name="edit-state">
                                            <option value="1">Đang hoạt động</option>
                                            <option value="0">Bị khóa</option>
                                        </select>';
                                    }
                                    else{
                                        $state='<label for="edit-role">Trạng thái:</label>
                                        <select id="edit-state" name="edit-state">
                                            <option value="0">Bị khóa</option>
                                            <option value="1">Đang hoạt động</option>
                                        </select>';
                                    }
                                    echo'
                                    <form class="user-form" id="user-form" action="active-edit-user.php" method="get">
                                    <div class="form-group">
                                        <label for="edit-email">Tên đăng nhập</label>
                                        <input type="edit-user" id="edit-user" name="edit-user" value="'.$row['username'].'" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="edit-email">Họ và tên</label>
                                        <input type="text" id="edit-name" name="edit-name" value="'.$row['name'].'" >
                                        <h5 id="editname" style="color:red"></h5>
                                    </div>
                                    <div class="form-group">
                                        <label for="edit-role">Ph&#226;n quy&#7873;n:</label>
                                        <select id="edit-role" name="edit-role" readonly>
                                            <option value="3">Admin</option>
                                            <option value="2">Người dùng</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                '.$state.'
                                </div>
                                    <div class="form-group">
                                        <label for="full_dc">Địa chỉ</label>
                                        <input type="text" name="diachi" id="diachi" placeholder="Địa chỉ cụ thể" value="'.$row['diachi'] .'" >
                                        <h5 id="editdiachi" style="color:red"></h5>
                                    </div>
                                    <div class="form-group">
                                        <label for="full_dc">Số điện thoại</label>
                                        <input type="text" name="sdt" id="sdt" placeholder="SĐT" value="'.$row['sdt'].'" >
                                        <h5 id="editsdt" style="color:red"></h5>
                                    </div>
                                    <div class="form-actions">
                                         <button type="button" onclick="checkedituser()" class="action-btn">Thay đổi</button>
                                        <a href="user-management.php" class="btn btn-secondary">Quay lại</a>
                                    </div>
                                </form>
                                    
                                    ';


                                }
                            }
                        
                            else{
                                $state='';
                                if($row['trangthai']==1){
                                    $state='<label for="edit-role">Trạng thái:</label>
                                    <select id="edit-state" name="edit-state">
                                        <option value="1">Đang hoạt động</option>
                                        <option value="0">Bị khóa</option>
                                    </select>';
                                }
                                else{
                                    $state='<label for="edit-role">Trạng thái:</label>
                                    <select id="edit-state" name="edit-state">
                                        <option value="0">Bị khóa</option>
                                        <option value="1">Đang hoạt động</option>
                                    </select>';
                                }
                                echo'
                                <form class="user-form" id="user-form" action="active-edit-user.php" method="get">
                                <div class="form-group">
                                    <label for="edit-email">Tên đăng nhập</label>
                                    <input type="edit-user" id="edit-user" name="edit-user" value="'.$row['username'].'" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="edit-email">Họ và tên</label>
                                    <input type="text" id="edit-name" name="edit-name" value="'.$row['name'].'" >
                                    <h5 id="editname" style="color:red"></h5>
                                </div>
                                <div class="form-group">
                                    <label for="edit-role">Ph&#226;n quy&#7873;n:</label>
                                    <select id="edit-role" name="edit-role" readonly>
                                        <option value="2">Người dùng</option>
                                        <option value="3">Admin</option>
                                    </select>
                                </div>
                                <div class="form-group">
                            '.$state.'
                            </div>
                                <div class="form-group">
                                    <label for="full_dc">Địa chỉ</label>
                                    <input type="text" name="diachi" id="diachi" placeholder="Địa chỉ cụ thể" value="'.$row['diachi'] .'" >
                                    <h5 id="editdiachi" style="color:red"></h5>
                                </div>
                                <div class="form-group">
                                    <label for="full_dc">Số điện thoại</label>
                                    <input type="text" name="sdt" id="sdt" placeholder="SĐT" value="'.$row['sdt'].'" >
                                    <h5 id="editsdt" style="color:red"></h5>
                                </div>
                                <div class="form-actions">
                                     <button type="button" onclick="checkedituser()" class="action-btn">Thay đổi</button>
                                    <a href="user-management.php" class="btn btn-secondary">Quay lại</a>
                                </div>
                            </form>
                                
                                ';

                            }?>
                            
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer>
            <div class="container">
                <p>Copyright © 2023 KẺ BUÔN TRANH. Ghi rõ nguồn "Kẻ buôn tranh" khi sử dụng thông tin từ trang web này.</p>
            </div>
        </footer> 
    </div>
    <script>
        lucide.createIcons();
    </script>
    <script src="../assets/js/popup.js"></script>
</body>
</html>
