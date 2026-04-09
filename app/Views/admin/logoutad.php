<?php
// BẮT BUỘC: Bắt đầu hoặc khôi phục phiên làm việc hiện có.
// Cần thiết để có thể thao tác với session hiện tại.
if (isset($_SESSION['loggedinad'])) {
    unset($_SESSION['loggedinad']); // Xóa biến 'loggedinad'
}

if (isset($_SESSION['passwordad'])) {
    unset($_SESSION['passwordad']); // Xóa biến 'passwordad'
}

if (isset($_SESSION['usernamead'])) {
    unset($_SESSION['usernamead']); // Xóa biến 'usernamead'
}

if (isset($_SESSION['quyenad'])) {
    unset($_SESSION['quyenad']); // Xóa biến 'quyenad'
}
// // 1. Hủy tất cả các biến session
// // Điều này xóa tất cả dữ liệu được lưu trữ trong mảng $_SESSION cho phiên làm việc hiện tại.
// $_SESSION = array(); // Gán mảng rỗng là cách hiệu quả để xóa tất cả biến

// // Hoặc bạn có thể dùng session_unset();
// // session_unset(); // Xóa tất cả các biến trong $_SESSION

// // 2. Hủy cookie session (Tùy chọn nhưng được khuyến nghị)
// // Điều này xóa session ID từ trình duyệt của người dùng, làm cho phiên làm việc trên máy chủ trở nên không thể truy cập được từ trình duyệt đó.
// // Kiểm tra nếu session sử dụng cookie
// if (ini_get("session.use_cookies")) {
//     $params = session_get_cookie_params();
//     // Đặt cookie session với thời gian sống trong quá khứ để xóa nó
//     setcookie(session_name(), '', time() - 42000,
//         $params["path"], $params["domain"],
//         $params["secure"], $params["httponly"]
//     );
// }

// // 3. Hủy phiên làm việc trên máy chủ
// // Thao tác này xóa dữ liệu session thực tế được lưu trữ trên máy chủ (ví dụ: trong file hoặc CSDL).
// session_destroy();

// // 4. Chuyển hướng người dùng đến trang khác sau khi đăng xuất
// // Thường là trang đăng nhập hoặc trang chủ.
header("Location: loginad.php"); // Thay login.php bằng trang bạn muốn chuyển hướng tới

// Rất quan trọng: Dừng việc thực thi script ngay sau khi chuyển hướng
exit(); // Hoặc die();
?>

