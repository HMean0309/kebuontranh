<?php

require_once BASE_PATH . '/app/Controllers/HomeController.php';
require_once BASE_PATH . '/app/Controllers/AuthController.php';
require_once BASE_PATH . '/app/Controllers/CartController.php';
require_once BASE_PATH . '/app/Controllers/OrderController.php';
require_once BASE_PATH . '/app/Controllers/ProductController.php';
require_once BASE_PATH . '/app/Controllers/AccountController.php';

return static function (Router $router): void {
    $homeController = new HomeController();
    $authController = new AuthController();
    $cartController = new CartController();
    $orderController = new OrderController();
    $productController = new ProductController();
    $accountController = new AccountController();

    $router->get('/', [$homeController, 'index']);
    $router->get('/index.php', [$homeController, 'index']);
    $router->get('/public/index.php', [$homeController, 'index']);
    $router->get('/index_account.php', [$homeController, 'indexAccount']);
    $router->get('/phanloai.php', [$homeController, 'category']);
    $router->get('/category_account.php', [$homeController, 'categoryAccount']);
    $router->get('/search.php', [$homeController, 'search']);
    $router->get('/search_account.php', [$homeController, 'searchAccount']);
    $router->get('/nangcao.php', [$homeController, 'advancedSearch']);
    $router->get('/nangcao_account.php', [$homeController, 'advancedSearchAccount']);

    $router->get('/dangnhap.php', [$authController, 'loginPage']);
    $router->post('/dangnhap.php', [$authController, 'loginPage']);
    $router->get('/dangnhap', [$authController, 'loginPage']);
    $router->post('/dangnhap', [$authController, 'loginPage']);
    $router->get('/dangki.php', [$authController, 'registerPage']);
    $router->post('/dangki.php', [$authController, 'registerPage']);
    $router->get('/dangki', [$authController, 'registerPage']);
    $router->post('/dangki', [$authController, 'registerPage']);
    $router->get('/logout.php', [$authController, 'logout']);

    $router->get('/cart.php', [$cartController, 'cartPage']);
    $router->post('/addtocart.php', [$cartController, 'addToCart']);
    $router->post('/changequantity.php', [$cartController, 'changeQuantity']);
    $router->get('/removecart.php', [$cartController, 'removeFromCart']);
    $router->get('/checkout.php', [$cartController, 'checkoutPage']);
    $router->post('/checkout.php', [$cartController, 'checkoutPage']);
    $router->post('/createnewdh.php', [$cartController, 'createOrder']);

    $router->get('/order_history.php', [$orderController, 'history']);
    $router->get('/order_id_history.php', [$orderController, 'detail']);
    $router->get('/cancel.php', [$orderController, 'cancel']);

    $router->get('/product_details.php', [$productController, 'detail']);
    $router->get('/product_details_account.php', [$productController, 'detailAccount']);

    $router->get('/account-info.php', [$accountController, 'profile']);
    $router->post('/account-info.php', [$accountController, 'profile']);
};

