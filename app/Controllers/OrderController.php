<?php

require_once BASE_PATH . '/app/Services/OrderService.php';

final class OrderController extends Controller
{
    private OrderService $orderService;

    public function __construct()
    {
        $this->orderService = new OrderService();
    }

    public function history(): void
    {
        $this->includeFile(BASE_PATH . '/app/Views/user/order_history.view.php');
    }

    public function detail(): void
    {
        $this->includeFile(BASE_PATH . '/app/Views/user/order_id_history.view.php');
    }

    public function cancel(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $donHangId = isset($_GET['dhid']) ? (int) $_GET['dhid'] : 0;
            $this->orderService->cancelOrder($donHangId);
            $this->redirect('order_id_history.php?dhid=' . $donHangId);
        }
        $this->redirect('order_history.php');
    }
}

