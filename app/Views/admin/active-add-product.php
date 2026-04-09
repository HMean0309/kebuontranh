<?php
if (!(isset($_SESSION['loggedinad']) && $_SESSION['loggedinad'] === true)) {
    header('Location: loginad.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add-product.php');
    exit();
}

$conn = Database::connection();

$productId = isset($_POST['pid']) ? (int) $_POST['pid'] : 0;
$productName = trim((string) ($_POST['ten'] ?? ''));
$productDescription = trim((string) ($_POST['mota'] ?? ''));
$margin = isset($_POST['loinhuan']) ? (float) $_POST['loinhuan'] : 20;
$categoryId = isset($_POST['product-category']) ? (int) $_POST['product-category'] : 0;

if ($productId <= 0 || $productName === '' || $productDescription === '' || $categoryId <= 0 || $margin < 0) {
    header('Location: add-product.php?error=invalid');
    exit();
}

$categoryName = '';
$stmtCategory = $conn->prepare('SELECT ten FROM loai_sanpham WHERE id = ? AND trangthai = 1 LIMIT 1');
$stmtCategory->bind_param('i', $categoryId);
$stmtCategory->execute();
$categoryResult = $stmtCategory->get_result();
if ($categoryResult && $categoryResult->num_rows > 0) {
    $categoryName = (string) $categoryResult->fetch_assoc()['ten'];
}
$stmtCategory->close();

if ($categoryName === '') {
    header('Location: add-product.php?error=category');
    exit();
}

if (!isset($_FILES['productImage']) || (int) $_FILES['productImage']['error'] !== UPLOAD_ERR_OK) {
    header('Location: add-product.php?error=image');
    exit();
}

$tmpName = (string) $_FILES['productImage']['tmp_name'];
$imageInfo = @getimagesize($tmpName);
if ($imageInfo === false) {
    header('Location: add-product.php?error=image');
    exit();
}

$allowedMimeToExt = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/gif' => 'gif',
    'image/webp' => 'webp',
];
$mime = (string) ($imageInfo['mime'] ?? '');
if (!isset($allowedMimeToExt[$mime])) {
    header('Location: add-product.php?error=image_type');
    exit();
}

$uploadDir = BASE_PATH . '/assets/img/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$fileName = $productId . '_' . time() . '.' . $allowedMimeToExt[$mime];
$destination = $uploadDir . $fileName;
if (!move_uploaded_file($tmpName, $destination)) {
    header('Location: add-product.php?error=upload');
    exit();
}

$initialQuantity = 0;
$initialCost = 0.0;
$sellPrice = 0.0;
$activeStatus = 1;

$stmtInsert = $conn->prepare(
    'INSERT INTO tranh (id, ten, loai, loai_id, mota, imgurl, gia, trangthai, soluong, gia_von, loinhuan)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
);
$stmtInsert->bind_param(
    'ississdiidd',
    $productId,
    $productName,
    $categoryName,
    $categoryId,
    $productDescription,
    $fileName,
    $sellPrice,
    $activeStatus,
    $initialQuantity,
    $initialCost,
    $margin
);

$ok = $stmtInsert->execute();
$stmtInsert->close();

if (!$ok) {
    if (file_exists($destination)) {
        @unlink($destination);
    }
    header('Location: add-product.php?error=save');
    exit();
}

header('Location: product-management.php?add=1');
exit();
