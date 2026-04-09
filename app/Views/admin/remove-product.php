<?php
$conn = Database::connection();
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['pid'])) {
    $pid = (int) $_GET['pid'];

    // Rubric: nếu sản phẩm chưa được nhập hàng → xoá hẳn, ngược lại → đánh dấu ẩn
    $stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM ctphieunhap WHERE idtranh = ?");
    $stmt->bind_param('i', $pid);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    if ($row && (int) $row['cnt'] > 0) {
        // Sản phẩm đã được nhập hàng → ẩn (đánh dấu trangthai = 0)
        $stmt = $conn->prepare("UPDATE tranh SET trangthai = 0 WHERE id = ?");
        $stmt->bind_param('i', $pid);
        $stmt->execute();
        $stmt->close();
        header("Location: product-management.php?hide=1");
    } else {
        // Sản phẩm chưa được nhập hàng → xoá hẳn trong CSDL
        $stmt = $conn->prepare("DELETE FROM tranh WHERE id = ?");
        $stmt->bind_param('i', $pid);
        $stmt->execute();
        $stmt->close();
        header("Location: product-management.php?rmove=1");
    }
    exit();
}
?>
