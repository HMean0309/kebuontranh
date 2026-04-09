<?php
if (!(isset($_SESSION['loggedinad']) && $_SESSION['loggedinad'] === true)) {
    header("Location: loginad.php");
    exit();
}
$conn = Database::connection();
if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    header("Location: user-management.php");
    exit();
}

$targetUsername = trim($_GET['edit-user'] ?? '');
$editName = trim($_GET['edit-name'] ?? '');
$editRole = isset($_GET['edit-role']) ? intval($_GET['edit-role']) : 0;
$editState = isset($_GET['edit-state']) ? intval($_GET['edit-state']) : -1;
$diachi = trim($_GET['diachi'] ?? '');
$sdt = trim($_GET['sdt'] ?? '');

if ($targetUsername === '' || $editName === '' || $diachi === '' || $sdt === '') {
    header("Location: user-management.php");
    exit();
}

if ($editRole !== 2 && $editRole !== 3) {
    header("Location: user-management.php");
    exit();
}

if ($editState !== 0 && $editState !== 1) {
    header("Location: user-management.php");
    exit();
}

$stmt = $conn->prepare("SELECT id, quyen FROM taikhoan WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $targetUsername);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows === 0) {
    $stmt->close();
    header("Location: user-management.php");
    exit();
}
$target = $res->fetch_assoc();
$stmt->close();

$targetRole = intval($target['quyen']);
$currentAdminRole = intval($_SESSION['quyenad'] ?? 0);

// Không cho sửa tài khoản admin tổng ở mọi trường hợp.
if ($targetRole === 1) {
    header("Location: edit-user.php?cusid=" . intval($target['id']));
    exit();
}

// Admin thường không được sửa tài khoản admin khác.
if ($currentAdminRole === 3 && $targetRole === 3) {
    header("Location: edit-user.php?cusid=" . intval($target['id']));
    exit();
}

$update = $conn->prepare("UPDATE taikhoan SET quyen=?, trangthai=?, diachi=?, sdt=?, name=? WHERE id=?");
$targetId = intval($target['id']);
$update->bind_param("iisssi", $editRole, $editState, $diachi, $sdt, $editName, $targetId);
$update->execute();
$update->close();

header("Location: user-management.php");
exit();
?>
