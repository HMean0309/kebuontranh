<?php

final class OrderService
{
    public function createOrderFromCart(string $username, array $post): void
    {
        if (!isset($post['tranhcheck']) || !is_array($post['tranhcheck']) || empty($post['tranhcheck'])) {
            throw new RuntimeException('Ban chua chon san pham de thanh toan.');
        }

        $diaChiMoi = isset($post['newdc']) ? trim((string) $post['newdc']) : '';
        $diaChiCu = isset($post['address_select']) ? trim((string) $post['address_select']) : '';
        $diaChi = $diaChiCu !== '' ? $diaChiCu : $diaChiMoi;
        $soDienThoai = isset($post['phone']) ? trim((string) $post['phone']) : '';
        $phuongThuc = isset($post['payment']) ? trim((string) $post['payment']) : '';

        if ($diaChi === '' || $soDienThoai === '' || $phuongThuc === '') {
            throw new RuntimeException('Thong tin giao hang chua day du.');
        }

        $cart = isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? $_SESSION['cart'] : [];
        if (empty($cart)) {
            throw new RuntimeException('Gio hang cua ban dang trong.');
        }

        $selectedIds = array_values(array_unique(array_map('intval', $post['tranhcheck'])));
        $selectedIds = array_filter($selectedIds, static fn($id): bool => $id > 0);
        if (empty($selectedIds)) {
            throw new RuntimeException('Danh sach san pham thanh toan khong hop le.');
        }

        $conn = Database::connection();
        $stmtKh = $conn->prepare('SELECT id FROM taikhoan WHERE username = ? LIMIT 1');
        $stmtKh->bind_param('s', $username);
        $stmtKh->execute();
        $khRes = $stmtKh->get_result();
        $khachHang = $khRes ? $khRes->fetch_assoc() : null;
        $stmtKh->close();

        if (!$khachHang) {
            throw new RuntimeException('Khong tim thay tai khoan thanh toan.');
        }

        $itemsCheckout = [];
        foreach ($selectedIds as $idSanPham) {
            if (!isset($cart[$idSanPham]) || !isset($cart[$idSanPham]['so_luong'])) {
                continue;
            }
            $soLuong = (int) $cart[$idSanPham]['so_luong'];
            if ($soLuong > 0) {
                $itemsCheckout[] = ['id' => $idSanPham, 'so_luong' => $soLuong];
            }
        }

        if (empty($itemsCheckout)) {
            throw new RuntimeException('Khong co san pham hop le de dat hang.');
        }

        $conn->begin_transaction();
        try {
            $nextIdRes = $conn->query('SELECT COALESCE(MAX(id), 0) + 1 AS next_id FROM donhang FOR UPDATE');
            if (!$nextIdRes) {
                throw new RuntimeException('Khong tao duoc ma don hang.');
            }
            $nextIdRow = $nextIdRes->fetch_assoc();
            $maDonHang = (int) $nextIdRow['next_id'];
            if ($maDonHang <= 0) {
                throw new RuntimeException('Ma don hang khong hop le.');
            }

            $stmtInsertDh = $conn->prepare('INSERT INTO donhang (id, idkhachhang, diachi, sdt, trangthai, phuongthuc) VALUES (?, ?, ?, ?, 1, ?)');
            $idKhachHang = (int) $khachHang['id'];
            $stmtInsertDh->bind_param('iisss', $maDonHang, $idKhachHang, $diaChi, $soDienThoai, $phuongThuc);
            if (!$stmtInsertDh->execute()) {
                throw new RuntimeException('Khong tao duoc don hang.');
            }
            $stmtInsertDh->close();

            $stmtLockSp = $conn->prepare('SELECT id, ten, gia, soluong, trangthai FROM tranh WHERE id = ? FOR UPDATE');
            $stmtInsertCt = $conn->prepare('INSERT INTO ctdonhang (iddonhang, idtranh, dongia, sl) VALUES (?, ?, ?, ?)');

            foreach ($itemsCheckout as $item) {
                $idSp = (int) $item['id'];
                $slMua = (int) $item['so_luong'];

                $stmtLockSp->bind_param('i', $idSp);
                $stmtLockSp->execute();
                $spRes = $stmtLockSp->get_result();
                $sp = $spRes ? $spRes->fetch_assoc() : null;

                if (!$sp || (int) $sp['trangthai'] !== 1) {
                    throw new RuntimeException('San pham da ngung ban.');
                }

                $tonKho = max(0, (int) $sp['soluong']);
                if ($tonKho < $slMua) {
                    throw new RuntimeException('So luong ton kho khong du cho san pham "' . $sp['ten'] . '".');
                }

                $donGia = (float) $sp['gia'];
                $stmtInsertCt->bind_param('iidi', $maDonHang, $idSp, $donGia, $slMua);
                if (!$stmtInsertCt->execute()) {
                    throw new RuntimeException('Khong luu duoc chi tiet don hang.');
                }
            }

            $stmtLockSp->close();
            $stmtInsertCt->close();
            $conn->commit();

            foreach ($itemsCheckout as $item) {
                unset($_SESSION['cart'][(int) $item['id']]);
            }
        } catch (Throwable $e) {
            $conn->rollback();
            throw $e;
        }
    }

    public function cancelOrder(int $donHangId): void
    {
        if ($donHangId <= 0) {
            return;
        }
        $conn = Database::connection();
        
        $sqlCheck = "SELECT trangthai FROM donhang WHERE id = $donHangId LIMIT 1";
        $res = $conn->query($sqlCheck);
        $dh = $res ? $res->fetch_assoc() : null;
        if (!$dh || (int)$dh['trangthai'] === 5) {
            return;
        }
        $oldStatus = (int) $dh['trangthai'];

        $conn->begin_transaction();
        try {
            $sql = 'UPDATE donhang SET trangthai=5 WHERE id=' . $donHangId;
            $conn->query($sql);

            if ($oldStatus === 4) {
                $sqlItems = "SELECT idtranh, sl FROM ctdonhang WHERE iddonhang = $donHangId";
                $resItems = $conn->query($sqlItems);
                if ($resItems && $resItems->num_rows > 0) {
                    $stmtUpdate = $conn->prepare('UPDATE tranh SET soluong = soluong + ? WHERE id = ?');
                    while ($item = $resItems->fetch_assoc()) {
                        $sl = (int)$item['sl'];
                        $idtranh = (int)$item['idtranh'];
                        $stmtUpdate->bind_param('ii', $sl, $idtranh);
                        $stmtUpdate->execute();
                    }
                    $stmtUpdate->close();
                }
            }
            $conn->commit();
        } catch (Throwable $e) {
            $conn->rollback();
            throw $e;
        }
    }
}
