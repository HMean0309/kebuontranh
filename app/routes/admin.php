<?php

require_once BASE_PATH . '/app/Controllers/Admin/AdminPageController.php';

return static function (Router $router): void {
    $adminController = new AdminPageController();

    $router->get('/admin', static function () use ($adminController): void {
        $adminController->run('index.php');
    });

    $router->get('/admin/index', static function () use ($adminController): void {
        $adminController->run('index.php');
    });

    $adminPages = [
        'index.php',
        'loginad.php',
        'logoutad.php',
        'user-management.php',
        'add-user.php',
        'edit-user.php',
        'active-edit-user.php',
        'product-management.php',
        'add-product.php',
        'edit-product.php',
        'active-add-product.php',
        'active-edit-product.php',
        'remove-product.php',
        'order-management.php',
        'detail-order.php',
        'Change_order_status.php',
        'active-change-status.php',
        'customer-invoices.php',
        'detail-invoice.php',
        'import-management.php',
        'add-import.php',
        'detail-import.php',
        'category-management.php',
        'inventory-report.php',
        'business_performance.php',
    ];

    foreach ($adminPages as $adminPage) {
        $router->get('/admin/' . $adminPage, static function () use ($adminController, $adminPage): void {
            $adminController->run($adminPage);
        });

        $router->post('/admin/' . $adminPage, static function () use ($adminController, $adminPage): void {
            $adminController->run($adminPage);
        });

        $adminRouteAlias = '/admin/' . str_replace('.php', '', $adminPage);
        $router->get($adminRouteAlias, static function () use ($adminController, $adminPage): void {
            $adminController->run($adminPage);
        });
        $router->post($adminRouteAlias, static function () use ($adminController, $adminPage): void {
            $adminController->run($adminPage);
        });
    }
};


