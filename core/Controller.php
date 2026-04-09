<?php

abstract class Controller
{
    protected function includeFile(string $path): void
    {
        if (!is_file($path)) {
            http_response_code(404);
            echo 'Not Found';
            return;
        }

        require $path;
    }

    protected function redirect(string $to): void
    {
        header('Location: ' . $to);
        exit;
    }

    protected function json(array $payload, int $statusCode = 200): void
    {
        if (ob_get_length()) {
            ob_clean();
        }
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload);
        exit;
    }
}

