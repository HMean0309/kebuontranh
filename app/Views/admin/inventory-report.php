<?php
if (!(isset($_SESSION['loggedinad']) && $_SESSION['loggedinad'] === true)) {
    header('Location: loginad.php');
    exit();
}

$conn = Database::connection();

$normalizeDate = static function (string $value, string $fallback): string {
    $value = trim($value);
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
        return $fallback;
    }
    return $value;
};

$today = date('Y-m-d');
$firstDayOfMonth = date('Y-m-01');

$threshold = isset($_GET['threshold']) ? max(1, (int) $_GET['threshold']) : 5;
$keyword = trim((string) ($_GET['keyword'] ?? ''));
$loaiId = isset($_GET['loai']) ? (int) $_GET['loai'] : 0;
$status = trim((string) ($_GET['status'] ?? ''));
$targetDate = $normalizeDate((string) ($_GET['target_date'] ?? $today), $today);
$fromDate = $normalizeDate((string) ($_GET['from_date'] ?? $firstDayOfMonth), $firstDayOfMonth);
$toDate = $normalizeDate((string) ($_GET['to_date'] ?? $today), $today);

if ($fromDate > $toDate) {
    $fromDate = $toDate;
}

$where = ' WHERE 1=1 ';
if ($keyword !== '') {
    $where .= " AND t.ten COLLATE utf8mb4_unicode_ci LIKE '%" . $conn->real_escape_string($keyword) . "%'";
}
if ($loaiId > 0) {
    $where .= ' AND t.loai_id = ' . $loaiId;
}
if ($status === 'active') {
    $where .= ' AND t.trangthai = 1';
}
if ($status === 'inactive') {
    $where .= ' AND t.trangthai = 0';
}

$targetDateEscaped = $conn->real_escape_string($targetDate);
$fromDateEscaped = $conn->real_escape_string($fromDate);
$toDateEscaped = $conn->real_escape_string($toDate);

$sqlStock = "SELECT
                t.id,
                t.ten,
                COALESCE(l.ten, t.loai) AS loai,
                t.soluong AS ton_hien_tai,
                t.gia_von,
                t.gia,
                t.trangthai,
                (
                    t.soluong
                    - COALESCE((
                        SELECT SUM(ctp.soluong)
                        FROM ctphieunhap ctp
                        INNER JOIN phieunhap pn ON pn.id = ctp.idphieunhap
                        WHERE ctp.idtranh = t.id
                          AND DATE(pn.ngaynhap) > '$targetDateEscaped'
                    ), 0)
                    + COALESCE((
                        SELECT SUM(ct.sl)
                        FROM ctdonhang ct
                        INNER JOIN donhang dh ON dh.id = ct.iddonhang
                        WHERE ct.idtranh = t.id
                          AND dh.trangthai = 4
                          AND DATE(COALESCE(dh.ngaygiao, dh.ngaydat)) > '$targetDateEscaped'
                    ), 0)
                ) AS ton_cuoi_ngay
            FROM tranh t
            LEFT JOIN loai_sanpham l ON l.id = t.loai_id
            $where
            ORDER BY ton_cuoi_ngay ASC, t.id DESC";
$stockRows = $conn->query($sqlStock);

$sqlFlow = "SELECT
                t.id,
                t.ten,
                COALESCE(l.ten, t.loai) AS loai,
                COALESCE((
                    SELECT SUM(ctp.soluong)
                    FROM ctphieunhap ctp
                    INNER JOIN phieunhap pn ON pn.id = ctp.idphieunhap
                    WHERE ctp.idtranh = t.id
                      AND DATE(pn.ngaynhap) BETWEEN '$fromDateEscaped' AND '$toDateEscaped'
                ), 0) AS tong_nhap,
                COALESCE((
                    SELECT SUM(ct.sl)
                    FROM ctdonhang ct
                    INNER JOIN donhang dh ON dh.id = ct.iddonhang
                    WHERE ct.idtranh = t.id
                      AND dh.trangthai = 4
                      AND DATE(COALESCE(dh.ngaygiao, dh.ngaydat)) BETWEEN '$fromDateEscaped' AND '$toDateEscaped'
                ), 0) AS tong_xuat,
                (
                    SELECT GROUP_CONCAT(DISTINCT pn.id ORDER BY pn.id DESC SEPARATOR ',')
                    FROM ctphieunhap ctp
                    INNER JOIN phieunhap pn ON pn.id = ctp.idphieunhap
                    WHERE ctp.idtranh = t.id
                      AND DATE(pn.ngaynhap) BETWEEN '$fromDateEscaped' AND '$toDateEscaped'
                ) AS ds_phieunhap,
                (
                    SELECT GROUP_CONCAT(DISTINCT dh.id ORDER BY dh.id DESC SEPARATOR ',')
                    FROM ctdonhang ct
                    INNER JOIN donhang dh ON dh.id = ct.iddonhang
                    WHERE ct.idtranh = t.id
                      AND dh.trangthai = 4
                      AND DATE(COALESCE(dh.ngaygiao, dh.ngaydat)) BETWEEN '$fromDateEscaped' AND '$toDateEscaped'
                ) AS ds_donxuat
            FROM tranh t
            LEFT JOIN loai_sanpham l ON l.id = t.loai_id
            $where
            ORDER BY t.id DESC";
$flowRows = $conn->query($sqlFlow);

$categoryRows = $conn->query('SELECT id, ten FROM loai_sanpham WHERE trangthai = 1 ORDER BY ten ASC');

$splitIds = static function (?string $ids): array {
    if ($ids === null || trim($ids) === '') {
        return [];
    }
    $parts = array_map('trim', explode(',', $ids));
    $parts = array_filter($parts, static fn($id): bool => ctype_digit($id));
    return array_map('intval', $parts);
};
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Tồn kho</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="../assets/css/admin-styles.css?v=20260331">
    <link rel="stylesheet" href="../assets/css/admin-ui.css?v=20260331">
    <style>
        .report-card + .report-card { margin-top: 20px; }
        .report-filters { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 12px; }
        .report-filters input, .report-filters select { min-height: 38px; }
        .status-ok { color: #15803d; font-weight: 700; }
        .status-low { color: #b45309; font-weight: 700; }
        .status-out { color: #b91c1c; font-weight: 700; }
        .link-group { display: flex; flex-wrap: wrap; gap: 8px; }
        .mini-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 56px;
            padding: 4px 8px;
            border-radius: 6px;
            background: #eff4ff;
            color: #1f4a8a;
            font-weight: 600;
        }
    </style>
</head>
<body>
<div class="page-container">
    <header class="admin-header">
        <div class="container">
            <a href="./index.php"><img style="width: 200px;height:100px;" src="../assets/img/logo.png" alt="logo"></a>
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
                <div class="user-icon"><i data-lucide="user-circle"></i></div>
                <span class="admin-name">Admin: <?php echo htmlspecialchars($_SESSION['usernamead']); ?></span>
                <a href="./logoutad.php" class="logout">&#272;&#259;ng xu&#7845;t</a>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="admin-panel admin-panel-single">
                <section class="card report-card" style="width:100%">
                    <h2 style="color:#b91c1c">Báo cáo tồn kho theo ngày (cuối ngày)</h2>
                    <form method="get" class="report-filters">
                        <input type="date" name="target_date" value="<?php echo htmlspecialchars($targetDate); ?>">
                        <input type="text" name="keyword" placeholder="Tìm tên tranh" value="<?php echo htmlspecialchars($keyword); ?>">
                        <select name="loai">
                            <option value="">Tất cả loại</option>
                            <?php if ($categoryRows && $categoryRows->num_rows > 0): ?>
                                <?php while ($category = $categoryRows->fetch_assoc()): ?>
                                    <option value="<?php echo (int) $category['id']; ?>" <?php echo ($loaiId === (int) $category['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['ten']); ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                        <select name="status">
                            <option value="">Tất cả trạng thái</option>
                            <option value="active" <?php echo ($status === 'active') ? 'selected' : ''; ?>>Đang bán</option>
                            <option value="inactive" <?php echo ($status === 'inactive') ? 'selected' : ''; ?>>Ngừng bán</option>
                        </select>
                        <input type="number" name="threshold" min="1" value="<?php echo (int) $threshold; ?>" placeholder="Ngưỡng sắp hết">
                        <input type="hidden" name="from_date" value="<?php echo htmlspecialchars($fromDate); ?>">
                        <input type="hidden" name="to_date" value="<?php echo htmlspecialchars($toDate); ?>">
                        <button type="submit" class="btn">Lọc</button>
                    </form>

                    <table>
                        <thead>
                            <tr>
                                <th>Mã</th>
                                <th>Tên tranh</th>
                                <th>Loại</th>
                                <th>Tồn cuối ngày</th>
                                <th>Giá vốn</th>
                                <th>Giá bán</th>
                                <th>Giá trị tồn (giá vốn)</th>
                                <th>Cảnh báo</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($stockRows && $stockRows->num_rows > 0): ?>
                            <?php while ($row = $stockRows->fetch_assoc()): ?>
                                <?php
                                $qty = max(0, (int) $row['ton_cuoi_ngay']);
                                $inventoryValue = $qty * (float) $row['gia_von'];
                                $warningClass = 'status-ok';
                                $warningText = 'Ổn';
                                if ($qty <= 0) {
                                    $warningClass = 'status-out';
                                    $warningText = 'Hết hàng';
                                } elseif ($qty <= $threshold) {
                                    $warningClass = 'status-low';
                                    $warningText = 'Sắp hết';
                                }
                                ?>
                                <tr>
                                    <td><?php echo (int) $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['ten']); ?></td>
                                    <td><?php echo htmlspecialchars($row['loai']); ?></td>
                                    <td><?php echo $qty; ?></td>
                                    <td><?php echo format_vnd((string) $row['gia_von']); ?></td>
                                    <td><?php echo format_vnd((string) $row['gia']); ?></td>
                                    <td><?php echo format_vnd((string) $inventoryValue); ?></td>
                                    <td class="<?php echo $warningClass; ?>"><?php echo $warningText; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="8">Không có dữ liệu phù hợp.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </section>

                <section class="card report-card" style="width:100%">
                    <h2 style="color:#b91c1c">Báo cáo số lượng nhập - xuất theo khoảng ngày</h2>
                    <form method="get" class="report-filters">
                        <input type="date" name="from_date" value="<?php echo htmlspecialchars($fromDate); ?>">
                        <input type="date" name="to_date" value="<?php echo htmlspecialchars($toDate); ?>">
                        <input type="text" name="keyword" placeholder="Tìm tên tranh" value="<?php echo htmlspecialchars($keyword); ?>">
                        <select name="loai">
                            <option value="">Tất cả loại</option>
                            <?php
                            $categoryRows2 = $conn->query('SELECT id, ten FROM loai_sanpham WHERE trangthai = 1 ORDER BY ten ASC');
                            if ($categoryRows2 && $categoryRows2->num_rows > 0):
                                while ($category = $categoryRows2->fetch_assoc()):
                            ?>
                                <option value="<?php echo (int) $category['id']; ?>" <?php echo ($loaiId === (int) $category['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['ten']); ?>
                                </option>
                            <?php
                                endwhile;
                            endif;
                            ?>
                        </select>
                        <select name="status">
                            <option value="">Tất cả trạng thái</option>
                            <option value="active" <?php echo ($status === 'active') ? 'selected' : ''; ?>>Đang bán</option>
                            <option value="inactive" <?php echo ($status === 'inactive') ? 'selected' : ''; ?>>Ngừng bán</option>
                        </select>
                        <input type="hidden" name="target_date" value="<?php echo htmlspecialchars($targetDate); ?>">
                        <input type="hidden" name="threshold" value="<?php echo (int) $threshold; ?>">
                        <button type="submit" class="btn">Lọc</button>
                    </form>

                    <table>
                        <thead>
                            <tr>
                                <th>Mã</th>
                                <th>Tên tranh</th>
                                <th>Loại</th>
                                <th>Tổng nhập</th>
                                <th>Tổng xuất (đơn thành công)</th>
                                <th>Chi tiết phiếu nhập</th>
                                <th>Chi tiết đơn xuất</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($flowRows && $flowRows->num_rows > 0): ?>
                            <?php while ($row = $flowRows->fetch_assoc()): ?>
                                <?php
                                $importIds = $splitIds($row['ds_phieunhap']);
                                $orderIds = $splitIds($row['ds_donxuat']);
                                ?>
                                <tr>
                                    <td><?php echo (int) $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['ten']); ?></td>
                                    <td><?php echo htmlspecialchars($row['loai']); ?></td>
                                    <td><?php echo (int) $row['tong_nhap']; ?></td>
                                    <td><?php echo (int) $row['tong_xuat']; ?></td>
                                    <td>
                                        <div class="link-group">
                                            <?php if (!empty($importIds)): ?>
                                                <?php foreach ($importIds as $importId): ?>
                                                    <a class="mini-link" href="detail-import.php?id=<?php echo $importId; ?>">PN#<?php echo $importId; ?></a>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <span>-</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="link-group">
                                            <?php if (!empty($orderIds)): ?>
                                                <?php foreach ($orderIds as $orderId): ?>
                                                    <a class="mini-link" href="detail-order.php?id=<?php echo $orderId; ?>">ĐH#<?php echo $orderId; ?></a>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <span>-</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7">Không có dữ liệu nhập/xuất trong khoảng ngày đã chọn.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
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
<script>lucide.createIcons();</script>
</body>
</html>
