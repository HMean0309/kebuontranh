<?php
if (!(isset($_SESSION['loggedinad']) && $_SESSION['loggedinad'] === true)) {
    header('Location: loginad.php');
    exit();
}

$conn = Database::connection();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Location: order-management.php');
    exit();
}

$orderId = isset($_GET['order-id']) ? (int) $_GET['order-id'] : 0;
$newStatus = isset($_GET['new-status']) ? (int) $_GET['new-status'] : 0;

if ($orderId <= 0 || $newStatus < 1 || $newStatus > 5) {
    header('Location: order-management.php');
    exit();
}

$conn->begin_transaction();
try {
    $oldStatus = 0;
    $stmtOrder = $conn->prepare('SELECT trangthai FROM donhang WHERE id = ? FOR UPDATE');
    $stmtOrder->bind_param('i', $orderId);
    $stmtOrder->execute();
    $orderRes = $stmtOrder->get_result();
    if ($orderRes && $orderRes->num_rows > 0) {
        $oldStatus = (int) $orderRes->fetch_assoc()['trangthai'];
    }
    $stmtOrder->close();

    if ($oldStatus <= 0) {
        throw new RuntimeException('Đơn hàng không tồn tại.');
    }

    if ($oldStatus !== $newStatus) {
        if ($oldStatus !== 4 && $newStatus === 4) {
            $stmtItems = $conn->prepare('SELECT idtranh, sl FROM ctdonhang WHERE iddonhang = ?');
            $stmtItems->bind_param('i', $orderId);
            $stmtItems->execute();
            $itemsRes = $stmtItems->get_result();
            $items = [];
            while ($itemsRes && $item = $itemsRes->fetch_assoc()) {
                $items[] = [
                    'idtranh' => (int) $item['idtranh'],
                    'sl' => (int) $item['sl'],
                ];
            }
            $stmtItems->close();

            $stmtLockProduct = $conn->prepare('SELECT soluong FROM tranh WHERE id = ? FOR UPDATE');
            $stmtDeduct = $conn->prepare('UPDATE tranh SET soluong = soluong - ? WHERE id = ? AND soluong >= ?');
            foreach ($items as $item) {
                $idtranh = $item['idtranh'];
                $sl = $item['sl'];

                $stmtLockProduct->bind_param('i', $idtranh);
                $stmtLockProduct->execute();
                $productRes = $stmtLockProduct->get_result();
                $product = $productRes ? $productRes->fetch_assoc() : null;
                $tonKho = $product ? (int) $product['soluong'] : 0;
                if ($tonKho < $sl) {
                    throw new RuntimeException('Không đủ tồn kho để giao thành công đơn hàng này.');
                }

                $stmtDeduct->bind_param('iii', $sl, $idtranh, $sl);
                $stmtDeduct->execute();
                if ($stmtDeduct->affected_rows <= 0) {
                    throw new RuntimeException('Không thể trừ tồn kho, vui lòng thử lại.');
                }
            }
            $stmtLockProduct->close();
            $stmtDeduct->close();
        }

        if ($oldStatus === 4 && $newStatus !== 4) {
            $stmtItems = $conn->prepare('SELECT idtranh, sl FROM ctdonhang WHERE iddonhang = ?');
            $stmtItems->bind_param('i', $orderId);
            $stmtItems->execute();
            $itemsRes = $stmtItems->get_result();
            $stmtRestore = $conn->prepare('UPDATE tranh SET soluong = soluong + ? WHERE id = ?');
            while ($itemsRes && $item = $itemsRes->fetch_assoc()) {
                $sl = (int) $item['sl'];
                $idtranh = (int) $item['idtranh'];
                $stmtRestore->bind_param('ii', $sl, $idtranh);
                $stmtRestore->execute();
            }
            $stmtRestore->close();
            $stmtItems->close();
        }

        if ($newStatus === 4) {
            $stmtUpdate = $conn->prepare('UPDATE donhang SET trangthai = ?, ngaygiao = CURRENT_TIMESTAMP() WHERE id = ?');
            $stmtUpdate->bind_param('ii', $newStatus, $orderId);
            $stmtUpdate->execute();
            $stmtUpdate->close();
        } else {
            $stmtUpdate = $conn->prepare('UPDATE donhang SET trangthai = ? WHERE id = ?');
            $stmtUpdate->bind_param('ii', $newStatus, $orderId);
            $stmtUpdate->execute();
            $stmtUpdate->close();
        }
    }

    $conn->commit();
    header('Location: order-management.php');
    exit();
} catch (Throwable $e) {
    $conn->rollback();
    header('Location: order-management.php?error=status');
    exit();
}
