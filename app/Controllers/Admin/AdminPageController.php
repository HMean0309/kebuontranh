<?php

final class AdminPageController extends Controller
{
    public function run(string $script): void
    {
        $safeName = basename($script);
        $this->includeFile(BASE_PATH . '/app/Views/admin/' . $safeName);
    }
}
