<?php

function app_config(string $key, mixed $default = null): mixed
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/../../config/app.php';
    }

    return $config[$key] ?? $default;
}

function format_vnd(float|int|string $amount): string
{
    return number_format((float) $amount, 0, ',', '.') . ' VNĐ';
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}



