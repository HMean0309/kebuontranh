<?php
// Kiểm tra xem thư mục 'img' có tồn tại không, nếu không thì tạo nó
$uploadDir = '../assets/img/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true); // Tạo thư mục với quyền ghi
}

// Kiểm tra xem yêu cầu có phải là phương thức POST không
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Kiểm tra xem có tệp được tải lên và không có lỗi ban đầu nào không
    if (isset($_FILES["productImage"]) && $_FILES["productImage"]["error"] == UPLOAD_ERR_OK) {
        // Nếu có tệp được tải lên và không có lỗi ban đầu,
        // thì tiếp tục với logic xử lý tệp của bạn.

        $targetFile = $uploadDir . basename($_FILES["productImage"]["name"]);
        $targetFile = $uploadDir .$_POST['pid'].".png";
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $uploadOk = 1; // Biến cờ của bạn

        // Kiểm tra xem tệp có phải là ảnh thực sự hay không
        $check = getimagesize($_FILES["productImage"]["tmp_name"]);
        if ($check !== false) {
            // echo "Tệp là một ảnh - " . $check["mime"] . ".";
            // $uploadOk = 1; // ? l? 1 r?i, kh?ng c?n g?n l?i
        } else {
            echo "Tệp không phải là ảnh.";
            header("Location: product-management.php?image=1");
            $uploadOk = 0;
        }

        // Các kiểm tra tiếp theo chỉ nên thực hiện nếu $uploadOk vẫn là 1
        // để tránh hiển thị nhiều thông báo lỗi không cần thiết hoặc xử lý sai.
        // Tuy nhiên, để giữ nguyên cấu trúc logic gốc của bạn,
        // các khối if riêng lẻ sẽ được giữ lại.

        // Ki?m tra xem t?p d? t?n t?i chua
        if ($uploadOk && file_exists($targetFile)) { // Thêm $uploadOk && để tránh kiểm tra thừa
            // echo "Xin l?i, t?p ? t?n t?i.";
            // $uploadOk = 0;
            header("Location: product-management.php?image=1");
        } elseif (!$uploadOk && file_exists($targetFile) && $check !== false) {
            // Tru?ng h?p n?y l? n?u $uploadOk d? l? 0 t? tru?c (v? d? kh?ng ph?i ?nh)
            // nhưng bạn vẫn muốn thông báo nếu tệp tồn tại (ít có khả năng xảy ra trong logic hiện tại)
            // Trong logic gốc của bạn, kiểm tra này chạy độc lập.
            // Để giữ nguyên hành vi gốc (có thể echo nhiều lỗi):
            if (file_exists($targetFile) && $check !== false ) { // Kiểm tra file_exists nếu nó là ảnh (để giống logic gốc)
                 // N?u check l? false (kh?ng ph?i ?nh) th? l?i "T?p kh?ng ph?i l? ?nh." d? du?c echo.
                 // Nếu là ảnh và tồn tại, thì echo lỗi tồn tại.
                 // Logic này hơi phức tạp nếu muốn giữ nguyên từng echo độc lập.
                 // C?ch don gi?n hon l? n?u $uploadOk d? l? 0 th? kh?ng echo l?i n?y n?a.
                 // Giữ theo code gốc:
                 // echo "Xin l?i, t?p ? t?n t?i."; $uploadOk = 0; (d?ng n?y s? du?c th?c thi n?u file_exists($targetFile) l? true)
                 // Vì vậy, nếu không phải ảnh VÀ tồn tại, nó sẽ echo cả hai.
                 // Để sửa điều này mà vẫn giữ logic "echo riêng lẻ":
                 header("Location: product-management.php?image=1");
            }
        }
        // Để giữ code gốc chính xác nhất:
        if (file_exists($targetFile)) { // Kiểm tra này trong code gốc của bạn là độc lập
            // N?u $check ? tr?n d? l?m $uploadOk = 0, v? file n?y cung t?n t?i,
            // C? hai th?ng b?o l?i s? du?c in ra v? $uploadOk s? du?c d?t l?i th?nh 0 (n?u n? d? l? 0).
            // echo "Xin l?i, t?p ? t?n t?i."; // Theo code g?c
            // $uploadOk = 0; // Theo code gốc
            // header("Location: product-management.php?image=1");
        }


        // Kiểm tra kích thước tệp (ví dụ: giới hạn 5MB)
        if ($_FILES["productImage"]["size"] > 5000000000) { // Kiểm tra này trong code gốc của bạn là độc lập
            echo "Xin lỗi, tệp của bạn quá lớn.";
            $uploadOk = 0;
            header("Location: product-management.php?image=1");
        }

        // Cho phép một số định dạng tệp nhất định
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($imageFileType, $allowedTypes)) { // Kiểm tra này trong code gốc của bạn là độc lập
            echo "Xin lỗi, chỉ cho phép các tệp JPG, JPEG, PNG & GIF.";
            $uploadOk = 0;
            header("Location: product-management.php?image=1");
        }

        // Kiểm tra nếu $uploadOk bị đặt thành 0 do một trong các lỗi trên
        if ($uploadOk == 0) {
            // Th?ng b?o n?y s? du?c n?i v?o sau c?c th?ng b?o l?i c? th? d? du?c echo ? tr?n.
            // Ví dụ: "Tệp không phải là ảnh. Xin lỗi, tệp của bạn không được tải lên."
            // ? tr?nh l?p l?i th?ng b?o n?u d? c? l?i c? th?, b?n c? th? c?n m?t logic ph?c t?p hon.
            // Tuy nhiên, theo cấu trúc gốc của bạn, thông báo này luôn hiển thị nếu $uploadOk là 0.
            echo " Xin lỗi, tệp của bạn không được tải lên."; 
            // Thêm khoảng trắng ở đầu cho dễ đọc nếu có lỗi trước đó.
            header("Location: product-management.php?image=1");
        } else {
            // Nếu mọi thứ đều ổn ($uploadOk = 1), thử tải tệp lên
            unlink("../assets/img/".$_POST['pid'].".png");
            if (move_uploaded_file($_FILES["productImage"]["tmp_name"], $targetFile)) {
                // L?y URL c?a t?p d? t?i l?n
                $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
                $host = $_SERVER['HTTP_HOST'];
                $scriptDir = dirname($_SERVER['PHP_SELF']);
                // Đảm bảo $scriptDir không phải là thư mục gốc (/) hoặc trống
                $baseUrl = rtrim($protocol . $host . ($scriptDir == '/' || $scriptDir == '\\' ? '' : $scriptDir), '/');

                $fileUrl = $baseUrl . '/' . $targetFile;
                echo "Tệp ". htmlspecialchars(basename($_FILES["productImage"]["name"])) . " đã được tải lên thành công.<br>";
                echo "URL của ảnh: <a href='" . $fileUrl . "'>" . $fileUrl . "</a>";
                echo  basename($targetFile);
                $conn = Database::connection();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $categoryId = isset($_POST['product-category']) ? intval($_POST['product-category']) : 0;
                    $categoryName = '';
                    if ($categoryId > 0) {
                        $categoryRes = $conn->query("SELECT ten FROM loai_sanpham WHERE id=" . $categoryId . " LIMIT 1");
                        if ($categoryRes && $categoryRes->num_rows > 0) {
                            $categoryRow = $categoryRes->fetch_assoc();
                            $categoryName = $categoryRow['ten'];
                        }
                    }
                    if ($categoryName === '') {
                        header("Location: edit-product.php?pid=".$_POST['pid']);
                        exit();
                    }
                    $new_gia_von = isset($_POST['gia_von']) ? floatval($_POST['gia_von']) : 0;
                    $new_loinhuan = isset($_POST['loinhuan']) ? floatval($_POST['loinhuan']) : 0;
                    $new_gia = round($new_gia_von * (1 + $new_loinhuan / 100));
                    $sql="UPDATE tranh set
                    ten='".$_POST['ten']."',
                    trangthai=".$_POST['trangthai'].",
                    mota='".$_POST['mota']."',
                    imgurl='".basename($targetFile)."',
                    loai='".$conn->real_escape_string($categoryName)."',
                    loai_id=".$categoryId.",
                    gia_von=".$new_gia_von.",
                    gia=".$new_gia.",
                    loinhuan=".$new_loinhuan."
                    where id=
                    '".$_POST['pid']."';";
                    $result = $conn->query($sql);
                    header("Location: product-management.php?update=1");
                }
            
            
            } else {
                echo "Xin lỗi, đã có lỗi khi di chuyển tệp của bạn.";
            }
        }
       
    } else {
        // Trường hợp này xảy ra nếu:
        // 1. $_FILES["productImage"] không được thiết lập (tên trường input sai hoặc không có tệp).
        // 2. HOẶC $_FILES["productImage"]["error"] KHÔNG PHẢI LÀ UPLOAD_ERR_OK.
        //    Điều này bao gồm UPLOAD_ERR_NO_FILE (input trống / không có tệp nào được chọn),
        //    hoặc các lỗi tải lên khác như giới hạn kích thước trong php.ini (UPLOAD_ERR_INI_SIZE), v.v.
        // Theo yêu cầu: "nếu input trống thì echo '123'"
                $conn = Database::connection();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $categoryId = isset($_POST['product-category']) ? intval($_POST['product-category']) : 0;
                    $categoryName = '';
                    if ($categoryId > 0) {
                        $categoryRes = $conn->query("SELECT ten FROM loai_sanpham WHERE id=" . $categoryId . " LIMIT 1");
                        if ($categoryRes && $categoryRes->num_rows > 0) {
                            $categoryRow = $categoryRes->fetch_assoc();
                            $categoryName = $categoryRow['ten'];
                        }
                    }
                    if ($categoryName === '') {
                        header("Location: edit-product.php?pid=".$_POST['pid']);
                        exit();
                    }
                    $new_gia_von = isset($_POST['gia_von']) ? floatval($_POST['gia_von']) : 0;
                    $new_loinhuan = isset($_POST['loinhuan']) ? floatval($_POST['loinhuan']) : 0;
                    $new_gia = round($new_gia_von * (1 + $new_loinhuan / 100));
                    $sql="UPDATE tranh set
                    ten='".$_POST['ten']."',
                    trangthai=".$_POST['trangthai'].",
                    mota='".$_POST['mota']."',
                    loai='".$conn->real_escape_string($categoryName)."',
                    loai_id=".$categoryId.",
                    gia_von=".$new_gia_von.",
                    gia=".$new_gia.",
                    loinhuan=".$new_loinhuan."
                    where id=
                    '".$_POST['pid']."';";
                    $result = $conn->query($sql);
                    header("Location: product-management.php?update=1");
                }
    }
}
// Nếu không phải là POST request (ví dụ: người dùng truy cập trực tiếp vào upload.php qua GET),
// không có hành động nào được thực hiện theo logic này.
// B?n c? th? mu?n hi?n th? bi?u m?u HTML t?i d?y ho?c m?t th?ng b?o kh?c.
?>
