<?php
if (!(isset($_SESSION['loggedinad']) && $_SESSION['loggedinad'] === true)) {
    header("Location: loginad.php");
    exit();
}

if (isset($_GET['complete'])) {
    echo "<script>window.addEventListener('load', function(){setTimeout(function(){alert('đăng nhập thành công');}, 200);});</script>";
}
$conn = Database::connection();
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 8;
$offset = ($page - 1) * $limit;

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$quyen = isset($_GET['quyen']) ? trim($_GET['quyen']) : '';

$where = " WHERE 1=1 ";
if ($keyword !== '') {
    $where .= " AND username COLLATE utf8mb4_unicode_ci LIKE '%" . $conn->real_escape_string($keyword) . "%'";
}
if ($quyen !== '') {
    $where .= " AND quyen = " . (int)$quyen;
}

$sql = "SELECT * FROM taikhoan " . $where . " ORDER BY id ASC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

$countSql = "SELECT COUNT(*) AS total FROM taikhoan " . $where;
$countRes = $conn->query($countSql);
$totalUsers = 0;
if ($countRes && $countRes->num_rows > 0) {
    $totalUsers = (int)$countRes->fetch_assoc()['total'];
}
$totalPages = max(1, (int)ceil($totalUsers / $limit));

function roleText($quyen) {
    if ((int)$quyen === 1) return 'Admin tổng';
    if ((int)$quyen === 3) return 'Admin';
    return 'Khách hàng';
}

function statusText($trangthai) {
    return ((int)$trangthai === 1) ? 'Đang hoạt động' : 'Bị khóa';
}

function statusClass($trangthai) {
    return ((int)$trangthai === 1) ? 'status-ok' : 'status-lock';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý người dùng</title>
    <script src="https://unpkg.com/lucide@latest"></script>
<style>
        :root {
            --brand-blue: #1A4185;
            --brand-gold: #FBBF49;
            --brand-light: #fedd9c;
            --brand-danger: #d10024;
        }
        .admin-content {
            border-left: 1px solid rgba(26, 65, 133, 0.15);
            background: #fffaf1;
        }
        .panel-card {
            background: #fff;
            border: 2px solid rgba(26, 65, 133, 0.14);
            border-radius: 14px;
            box-shadow: 0 12px 30px rgba(26, 65, 133, 0.08);
            padding: 20px;
        }
        .panel-title {
            margin: 0 0 14px;
            color: var(--brand-blue);
            font-size: 28px;
        }
        .filter-form {
            display: grid;
            grid-template-columns: 1.6fr 0.8fr auto;
            gap: 10px;
            margin-bottom: 14px;
            align-items: center;
        }
        .filter-form input,
        .filter-form select {
            border: 1px solid #d9e0ef;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 14px;
            color: #19325f;
            outline: none;
            box-sizing: border-box;
            width: 100%;
        }
        .filter-form input:focus,
        .filter-form select:focus {
            border-color: var(--brand-blue);
            box-shadow: 0 0 0 3px rgba(26, 65, 133, 0.12);
        }
        .btn-filter {
            border: none;
            border-radius: 10px;
            background: var(--brand-blue);
            color: #fff;
            padding: 10px 16px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-filter:hover {
            filter: brightness(1.08);
        }
        .table-wrap {
            overflow-x: auto;
        }
        .user-table {
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #e5ebf6;
        }
        .user-table th {
            background-color: var(--brand-blue);
            color: #fff;
            font-size: 14px;
            letter-spacing: 0.2px;
        }
        .user-table td {
            color: #1b3561;
        }
        .user-table tbody td {
            background: #ffffff;
        }
        .user-table tbody tr:nth-child(even) td {
            background: #f7faff;
        }
        .user-table tbody tr:hover td {
            background: #ecf3ff !important;
        }
        .status-pill {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 12px;
        }
        .status-ok {
            color: #0a7a3f;
            background: #dcfce7;
        }
        .status-lock {
            color: #b42318;
            background: #fee4e2;
        }
        .edit-link {
            display: inline-block;
            text-decoration: none;
            padding: 7px 12px;
            border-radius: 8px;
            color: #fff;
            background: #1A4185;
            font-weight: 700;
        }
        .edit-link:hover {
            filter: brightness(1.08);
        }
        .empty-box {
            margin: 14px 0;
            border: 1px dashed #d8b4b4;
            background: #fff1f2;
            color: #9f1239;
            border-radius: 10px;
            padding: 14px;
            font-weight: 700;
        }
        .pagination {
            margin-top: 18px;
        }
        @media (max-width: 900px) {
            .filter-form {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link rel="stylesheet" href="../assets/css/admin-styles.css?v=20260331">
    <link rel="stylesheet" href="../assets/css/admin-ui.css?v=20260331">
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
                <div class="admin-panel">
                    <div class="admin-sidebar">
                        <h2>Quản lý người dùng</h2>
                        <ul>
                            <li><a class="active" href="./user-management.php">Danh sách người dùng</a></li>
                            <li><a href="./add-user.php">Thêm người dùng mới</a></li>
                        </ul>
                    </div>

                    <div class="admin-content">
                        <div class="panel-card">
                            <h2 class="panel-title">Danh sách người dùng</h2>

                            <form action="user-management.php" method="get" class="filter-form">
                                <input id="keyword" name="keyword" type="text" placeholder="Nhập tên đăng nhập" value="<?php echo htmlspecialchars($keyword); ?>">
                                <select name="quyen" id="quyen">
                                    <option value="" <?php echo ($quyen === '') ? 'selected' : ''; ?>>Tất cả quyền</option>
                                    <option value="2" <?php echo ($quyen === '2') ? 'selected' : ''; ?>>Khách hàng</option>
                                    <option value="1" <?php echo ($quyen === '1') ? 'selected' : ''; ?>>Admin tổng</option>
                                    <option value="3" <?php echo ($quyen === '3') ? 'selected' : ''; ?>>Admin</option>
                                </select>
                                <button class="btn-filter" type="submit">Lọc</button>
                            </form>

                            <?php if ($result && $result->num_rows > 0): ?>
                                <div class="table-wrap">
                                    <table class="user-table">
                                        <thead>
                                            <tr>
                                                <th>Mã</th>
                                                <th>Tên đăng nhập</th>
                                                <th>Ph&#226;n quy&#7873;n</th>
                                                <th>Trạng thái</th>
                                                <th>Sửa</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php while ($row = $result->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo (int)$row['id']; ?></td>
                                                <td><?php echo htmlspecialchars($row['username']); ?></td>
                                                <td><?php echo roleText($row['quyen']); ?></td>
                                                <td><span class="status-pill <?php echo statusClass($row['trangthai']); ?>"><?php echo statusText($row['trangthai']); ?></span></td>
                                                <td>
                                                    <?php if ((int)$row['quyen'] === 1): ?>
                                                        <span class="status-pill status-lock">Không cho sửa</span>
                                                    <?php else: ?>
                                                        <a class="edit-link" href="edit-user.php?cusid=<?php echo (int)$row['id']; ?>">Sửa</a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="empty-box">Không có tài khoản phù hợp với bộ lọc hiện tại.</div>
                            <?php endif; ?>

                            <div class="pagination">
                                <?php

                                $baseParams = [];
                                if ($keyword !== '') { $baseParams['keyword'] = $keyword; }
                                if ($quyen !== '') { $baseParams['quyen'] = $quyen; }

                                $prevPage = max(1, $page - 1);
                                $nextPage = min($totalPages, $page + 1);

                                $params = $baseParams; $params['page'] = 1;
                                echo '<a class="cay" href="user-management.php?' . htmlspecialchars(http_build_query($params)) . '">&laquo;</a>';

                                $params = $baseParams; $params['page'] = $prevPage;
                                echo '<a class="cay" href="user-management.php?' . htmlspecialchars(http_build_query($params)) . '">&#8249;</a>';

                                for ($i = 1; $i <= $totalPages; $i++) {
                                    $params = $baseParams; $params['page'] = $i;
                                    if ($i === $page) {
                                        echo '<a class="cay active" href="user-management.php?' . htmlspecialchars(http_build_query($params)) . '">' . $i . '</a>';
                                    } else {
                                        echo '<a class="cay" href="user-management.php?' . htmlspecialchars(http_build_query($params)) . '">' . $i . '</a>';
                                    }
                                }

                                $params = $baseParams; $params['page'] = $nextPage;
                                echo '<a class="cay" href="user-management.php?' . htmlspecialchars(http_build_query($params)) . '">&#8250;</a>';

                                $params = $baseParams; $params['page'] = $totalPages;
                                echo '<a class="cay" href="user-management.php?' . htmlspecialchars(http_build_query($params)) . '">&raquo;</a>';
                                ?>
                            </div>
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
</body>
</html>
