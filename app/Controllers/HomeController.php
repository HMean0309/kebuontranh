<?php

final class HomeController extends Controller
{
    public function index(): void
    {
        $this->includeFile(BASE_PATH . '/app/Views/user/index.view.php');
    }

    public function indexAccount(): void
    {
        $this->includeFile(BASE_PATH . '/app/Views/user/index_account.view.php');
    }

    public function category(): void
    {
        $this->includeFile(BASE_PATH . '/app/Views/user/phanloai.view.php');
    }

    public function categoryAccount(): void
    {
        $this->includeFile(BASE_PATH . '/app/Views/user/category_account.view.php');
    }

    public function search(): void
    {
        $this->includeFile(BASE_PATH . '/app/Views/user/search.view.php');
    }

    public function searchAccount(): void
    {
        $this->includeFile(BASE_PATH . '/app/Views/user/search_account.view.php');
    }

    public function advancedSearch(): void
    {
        $this->includeFile(BASE_PATH . '/app/Views/user/nangcao.view.php');
    }

    public function advancedSearchAccount(): void
    {
        $this->includeFile(BASE_PATH . '/app/Views/user/nangcao_account.view.php');
    }
}

