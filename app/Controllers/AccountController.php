<?php

final class AccountController extends Controller
{
    public function profile(): void
    {
        $this->includeFile(BASE_PATH . '/app/Views/user/account-info.view.php');
    }
}

