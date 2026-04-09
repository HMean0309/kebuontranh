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
if(!isset($_GET['pid'])){
    header("Location: index.php");
}
$categories = [];
$cateResult = $conn->query("SELECT id, ten FROM loai_sanpham WHERE trangthai=1 ORDER BY ten ASC");
if ($cateResult && $cateResult->num_rows > 0) {
    while ($cate = $cateResult->fetch_assoc()) {
        $categories[] = $cate;
    }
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
        <?php

                     $sql = "SELECT * FROM tranh where id=".$_GET['pid'].";";
                     $result = $conn->query($sql);
                     $row='';
                     if ($result && $result->num_rows > 0) {
                       $row = $result->fetch_assoc();
                     }
                    ?>
            <div class="container">
                <div class="admin-content">
                    
                    <section id="edit-product" style="
                    margin-top: 0px;
                    border-top-width: 0px; "> 
                    <form action="active-edit-product.php" id="editpd" method="post" enctype="multipart/form-data">
                        <h2>sửa sản phẩm mã <?php echo $_GET['pid'] ?></h2>
                            <div class="form-group">
                                <label for="product-name" id="errorname">tên sản phẩm</label>
                                <input type="hidden" id="pid" name="pid" value="<?php echo $_GET['pid'] ?>" >
                                <input type="text" id="ten" name="ten" value="<?php echo $row['ten'] ?>" required minlength="2" maxlength="255">
                            </div>
                            <div class="form-group">
                                <label for="product-description"  id="errormota">mô tả</label>
                                <textarea id="mota" name="mota" required minlength="10"><?php echo $row['mota'] ?></textarea>
                            </div>
                            <div class="form-group">
                                <label for="gia_von" id="errorgia_von">Giá vốn (VNĐ)</label>
                                <input type="number" id="gia_von" name="gia_von" value="<?php echo (float)$row['gia_von']; ?>" min="0" step="1" required onchange="calcPrice()" onkeyup="calcPrice()">
                            </div>
                            <div class="form-group">
                                <label for="loinhuan" id="errorloinhuan">% Lợi nhuận</label>
                                <input type="number" id="loinhuan" name="loinhuan" value="<?php echo $row['loinhuan']; ?>" min="0" step="1" required onchange="calcPrice()" onkeyup="calcPrice()">
                            </div>
                            <div class="form-group">
                                <label for="product-price" id="errorgia">Giá bán (Tự động tính)</label>
                                <input type="number" id="gia" name="gia" value="<?php echo (float)$row['gia'] ?>" readonly style="background-color: #e9ecef;" >
                            </div>
                            <div class="form-group">
                                <label for="product-category" id="errorloai">loại tranh</label>
                                <select id="product-category" name="product-category" required style="padding-top: 15px; padding-bottom: 15px">
                                    <option value="">-- chọn loại --</option>
                                    <?php foreach ($categories as $cate): ?>
                                    <option value="<?php echo intval($cate['id']); ?>"><?php echo htmlspecialchars($cate['ten']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?php

                                $selectedCategoryId = isset($row['loai_id']) ? intval($row['loai_id']) : 0;
                                if ($selectedCategoryId === 0 && !empty($row['loai'])) {
                                    $tmpRes = $conn->query("SELECT id FROM loai_sanpham WHERE ten='" . $conn->real_escape_string($row['loai']) . "' LIMIT 1");
                                    if ($tmpRes && $tmpRes->num_rows > 0) {
                                        $tmpRow = $tmpRes->fetch_assoc();
                                        $selectedCategoryId = intval($tmpRow['id']);
                                    }
                                }
                                echo '<script>document.getElementById(\'product-category\').value=\'' . $selectedCategoryId . '\';</script>';
                                ?>
                            </div>
                            <div class="form-group">
                                <label for="trangthai" id="errortrangthai">Trạng thái</label>
                                <select id="trangthai" name="trangthai"  style="padding-top: 15px; padding-bottom: 15px">
                                <option value="0">ngưng bán( bị ẩn )</option>    
                                <option value="1" selected>đang bán</option>
                                    
                                </select>
                                <?php echo '<script>document.getElementById(\'trangthai\').value=\''.$row['trangthai'].'\';</script>' ?>
                            </div>
                            <div class="form-group">
                                <label for="product-image" id="errormanh">Ảnh sản phẩm</label>
                                <img id="img" src="../assets/img/<?php echo $row['imgurl'] ?>" width="559px" height="691px">
                                <input type="file" id="productImage" name="productImage" accept="image/*">
                                <p class="help-text">Giữ trống nếu muốn giữ lại hình ảnh cũ</p>
                            </div>
                            <a  onclick="myFunction()"  value="Tải ảnh lên" name="submit" class="action-btn" style="background-color:green;color: white; ">Cập nhật</a>
                            <script>
                            function calcPrice() {
                                var gia_von = parseFloat(document.getElementById('gia_von').value) || 0;
                                var loinhuan = parseFloat(document.getElementById('loinhuan').value) || 0;
                                var gia_ban = gia_von * (1 + loinhuan / 100);
                                document.getElementById('gia').value = Math.round(gia_ban);
                            }

                            function myFunction(){
                                let xacNhanXoa = confirm("Bạn có chắc chắn muốn chỉnh sửa không?");

                                if (xacNhanXoa) {
                                const inputFile = document.getElementById('productImage');
                                document.getElementById('errormanh').innerText='ảnh sản phẩm '
                                        document.getElementById('errormanh').style.color='black'
                                        document.getElementById('errorname').innerText='tên sản phẩm' 
                                        document.getElementById('errorname').style.color='black'
                                        document.getElementById('errormota').innerText='Mô tả'
                                        document.getElementById('errormota').style.color='black'
                                        document.getElementById('errorloai').innerText='loại tranh'
                                        document.getElementById('errorloai').style.color='black'
                                        document.getElementById('errorloinhuan').innerText='% Lợi nhuận'
                                        document.getElementById('errorloinhuan').style.color='black'
                                        document.getElementById('errorgia_von').innerText='Giá vốn (VNĐ)'
                                        document.getElementById('errorgia_von').style.color='black'
                                        // document.getElementById('errorgia').innerText='Giá '
                                        // document.getElementById('errorgia').style.color='black'
                                        // document.getElementById('errorgia').innerText='Giá'
                                        // document.getElementById('errorgia').style.color='black';
                                    check=0;
                                    // // 2. Truy cập thuộc tính .files và kiểm tra .length
                                    // if (inputFile.files.length === 0) {
                                    //     // length bằng 0 nghĩa là không có file nào được chọn
                                    //     alert("Trường chọn ảnh sản phẩm đang trống (chưa chọn file).");
                                    //     return true; // Trả về true nếu trống
                                    // }
                                    if(document.getElementById('ten').value==''){
                                        check=1;
                                        document.getElementById('errorname').innerText='tên sản phẩm *bạn chưa nhập tên sản phẩm'
                                        document.getElementById('errorname').style.color='red'
                                    }

                                    if(document.getElementById('mota').value==''){
                                        check=1;
                                        document.getElementById('errormota').innerText='Mô tả *bạn chưa nhập mô tả'
                                        document.getElementById('errormota').style.color='red'
                                    }
                                    if(document.getElementById('product-category').value==''){
                                        check=1;
                                        document.getElementById('errorloai').innerText='loại tranh *bạn chưa chọn loại'
                                        document.getElementById('errorloai').style.color='red'
                                    }
                                    if(Number(document.getElementById('loinhuan').value) < 0){
                                        check=1;
                                        document.getElementById('errorloinhuan').innerText='% Lợi nhuận *không được âm'
                                        document.getElementById('errorloinhuan').style.color='red'
                                    }
                                    if(Number(document.getElementById('gia_von').value) < 0){
                                        check=1;
                                        document.getElementById('errorgia_von').innerText='Giá vốn *không được âm'
                                        document.getElementById('errorgia_von').style.color='red'
                                    }
                                    /*
                                    if(document.getElementById('gia').value==''){
                                        check=1;
                                        document.getElementById('errorgia').innerText='Giá *bạn chưa nhập giá'
                                        document.getElementById('errorgia').style.color='red'
                                    }
                                    else if(Number(document.getElementById('gia').value)>10000000000||Number(document.getElementById('gia').value)<10000){
                                        check=1;
                                        document.getElementById('errorgia').innerText='giá *giá trị của sản phẩm từ 10.000 đến 10.000.000.000'
                                        document.getElementById('errorgia').style.color='red';
                                    }
                                    */
                                    if(check==1){
                                        window.scrollTo(0,0)
                                    }else{
                                        document.getElementById('editpd').submit();
                                    }
                                }else{}
                            }
                            
                            </script>
                              <a href="product-management.php"  class="action-btn" style="background-color: red; color: white;">Quay lại</a>
                           
                    
                        </form>
                    </section>
                </div>
            </div>
        </main>

        <footer>
            <div class="container">
                <p>Copyright © 2023 KẺ BUÔN TRANH. Ghi rõ nguồn "Kẻ buôn tranh" khi sử dụng thông tin từ trang web này.</p>
            </div>
        </footer>
    </div>
    <script src="../assets/js/popup.js"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
