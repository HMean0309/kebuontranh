<?php

final class CartService
{
    public function addToCart(int $maSanPham, int $soLuong, string $tenSanPham): array
    {
        if ($maSanPham <= 0 || $soLuong <= 0) {
            return ['success' => false, 'message' => 'Du lieu them gio hang khong hop le.'];
        }

        $conn = Database::connection();
        $stmt = $conn->prepare('SELECT id, ten, soluong, trangthai FROM tranh WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $maSanPham);
        $stmt->execute();
        $result = $stmt->get_result();
        $sanPham = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        if (!$sanPham || (int) $sanPham['trangthai'] !== 1) {
            return ['success' => false, 'message' => 'San pham khong ton tai hoac da ngung ban.'];
        }

        $tonKho = max(0, (int) $sanPham['soluong']);
        if ($tonKho <= 0) {
            return ['success' => false, 'message' => 'San pham da het hang.', 'max_stock' => 0];
        }

        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $soLuongHienTai = isset($_SESSION['cart'][$maSanPham]['so_luong']) ? (int) $_SESSION['cart'][$maSanPham]['so_luong'] : 0;
        $soLuongMoi = $soLuongHienTai + $soLuong;

        if ($soLuongMoi > $tonKho) {
            return [
                'success' => false,
                'message' => 'Vuot qua so luong ton kho hien tai.',
                'current_quantity' => $soLuongHienTai,
                'max_stock' => $tonKho,
            ];
        }

        $_SESSION['cart'][$maSanPham] = [
            'ma_san_pham' => $maSanPham,
            'so_luong' => $soLuongMoi,
        ];

        $tongSoLuongTrongGio = 0;
        foreach ($_SESSION['cart'] as $item) {
            $tongSoLuongTrongGio += isset($item['so_luong']) ? (int) $item['so_luong'] : 0;
        }

        return [
            'success' => true,
            'message' => 'Da them "' . htmlspecialchars($tenSanPham, ENT_QUOTES, 'UTF-8') . '" vao gio hang.',
            'current_quantity' => $soLuongMoi,
            'max_stock' => $tonKho,
            'tongSoLuongTrongGio' => $tongSoLuongTrongGio,
        ];
    }

    public function changeQuantity(int $maSanPham, int $soLuong): array
    {
        if ($maSanPham <= 0 || $soLuong < 0) {
            return ['thanhCong' => false, 'thongBao' => 'Du lieu cap nhat khong hop le.'];
        }

        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart']) || !isset($_SESSION['cart'][$maSanPham])) {
            return ['thanhCong' => false, 'thongBao' => 'San pham khong ton tai trong gio hang.'];
        }

        $conn = Database::connection();
        $stmt = $conn->prepare('SELECT id, soluong, trangthai FROM tranh WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $maSanPham);
        $stmt->execute();
        $result = $stmt->get_result();
        $sanPham = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        if (!$sanPham || (int) $sanPham['trangthai'] !== 1) {
            unset($_SESSION['cart'][$maSanPham]);
            return [
                'thanhCong' => false,
                'thongBao' => 'San pham da ngung ban, da duoc xoa khoi gio hang.',
                'soLuongHopLe' => 0,
            ];
        }

        $tonKho = max(0, (int) $sanPham['soluong']);

        if ($soLuong === 0) {
            unset($_SESSION['cart'][$maSanPham]);
            return [
                'thanhCong' => true,
                'thongBao' => 'Da xoa san pham khoi gio hang.',
                'soLuongHopLe' => 0,
                'tonKho' => 0,
            ];
        }

        if ($tonKho <= 0) {
            unset($_SESSION['cart'][$maSanPham]);
            return [
                'thanhCong' => false,
                'thongBao' => 'San pham da het hang, da xoa khoi gio hang.',
                'soLuongHopLe' => 0,
                'tonKho' => 0,
            ];
        }

        if ($soLuong > $tonKho) {
            $_SESSION['cart'][$maSanPham]['so_luong'] = $tonKho;
            return [
                'thanhCong' => false,
                'thongBao' => 'So luong vuot ton kho. Da dieu chinh ve muc toi da hien tai.',
                'soLuongHopLe' => $tonKho,
                'tonKho' => $tonKho,
            ];
        }

        $_SESSION['cart'][$maSanPham]['so_luong'] = $soLuong;
        return [
            'thanhCong' => true,
            'thongBao' => 'Da cap nhat so luong.',
            'soLuongHopLe' => $soLuong,
            'tonKho' => $tonKho,
        ];
    }

    public function removeFromCart(int $maSanPham): void
    {
        if (isset($_SESSION['cart'][$maSanPham])) {
            unset($_SESSION['cart'][$maSanPham]);
        }
    }
}

