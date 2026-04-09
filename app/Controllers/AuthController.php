<?php

final class AuthController extends Controller
{
    public function loginPage(): void
    {
        $this->includeFile(BASE_PATH . '/app/Views/user/dangnhap.view.php');
    }

    public function registerPage(): void
    {
        $this->includeFile(BASE_PATH . '/app/Views/user/dangki.view.php');
    }

    public function logout(): void
    {
        if (isset($_SESSION['loggedin'])) {
            unset($_SESSION['loggedin']);
        }
        if (isset($_SESSION['password'])) {
            unset($_SESSION['password']);
        }
        if (isset($_SESSION['username'])) {
            unset($_SESSION['username']);
        }
        if (isset($_SESSION['cart'])) {
            unset($_SESSION['cart']);
        }
        $this->redirect('index.php');
    }
}

