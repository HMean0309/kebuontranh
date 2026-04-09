<?php

final class ProductController extends Controller
{
    public function detail(): void
    {
        $this->includeFile(BASE_PATH . '/app/Views/user/product_details.view.php');
    }

    public function detailAccount(): void
    {
        $this->includeFile(BASE_PATH . '/app/Views/user/product_details_account.view.php');
    }
}

