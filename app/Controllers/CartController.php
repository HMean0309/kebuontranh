<?php

require_once BASE_PATH . '/app/Services/CartService.php';
require_once BASE_PATH . '/app/Services/OrderService.php';

final class CartController extends Controller
{
    private CartService $cartService;
    private OrderService $orderService;

    public function __construct()
    {
        $this->cartService = new CartService();
        $this->orderService = new OrderService();
    }

    public function cartPage(): void
    {
        $this->includeFile(BASE_PATH . '/app/Views/user/cart.view.php');
    }

    public function addToCart(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Yeu cau khong hop le.'], 405);
        }

        $maSanPham = isset($_POST['ma_san_pham']) ? (int) $_POST['ma_san_pham'] : 0;
        $soLuong = isset($_POST['so_luong']) ? (int) $_POST['so_luong'] : 0;
        $tenSanPham = isset($_POST['ten_san_pham']) ? trim((string) $_POST['ten_san_pham']) : 'san pham';

        $payload = $this->cartService->addToCart($maSanPham, $soLuong, $tenSanPham);
        $this->json($payload, isset($payload['success']) && $payload['success'] ? 200 : 400);
    }

    public function changeQuantity(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['thanhCong' => false, 'thongBao' => 'Yeu cau khong hop le.'], 405);
        }

        $maSanPham = isset($_POST['maSanPham']) ? (int) $_POST['maSanPham'] : 0;
        $soLuong = isset($_POST['soLuong']) ? (int) $_POST['soLuong'] : -1;

        $payload = $this->cartService->changeQuantity($maSanPham, $soLuong);
        $this->json($payload, isset($payload['thanhCong']) && $payload['thanhCong'] ? 200 : 400);
    }

    public function removeFromCart(): void
    {
        $maSanPham = isset($_GET['remove']) ? (int) $_GET['remove'] : 0;
        $this->cartService->removeFromCart($maSanPham);
        $this->redirect('cart.php');
    }

    public function checkoutPage(): void
    {
        $this->includeFile(BASE_PATH . '/app/Views/user/checkout.view.php');
    }

    public function createOrder(): void
    {
        if (!(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true)) {
            $this->redirect('dangnhap.php');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('cart.php');
        }

        $username = isset($_SESSION['username']) ? (string) $_SESSION['username'] : '';
        try {
            $this->orderService->createOrderFromCart($username, $_POST);
            $this->redirect('index_account.php');
        } catch (Throwable $e) {
            $_SESSION['cart_error'] = $e->getMessage();
            $this->redirect('cart.php');
        }
    }
}

