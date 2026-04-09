<?php

final class Database
{
    private static ?mysqli $connection = null;

    public static function connection(): mysqli
    {
        if (self::$connection instanceof mysqli) {
            return self::$connection;
        }

        $config = require __DIR__ . '/../config/database.php';

        $conn = new mysqli(
            $config['host'],
            $config['username'],
            $config['password'],
            $config['database'],
            (int) $config['port']
        );

        if ($conn->connect_error) {
            throw new RuntimeException('Khong the ket noi CSDL: ' . $conn->connect_error);
        }

        $conn->set_charset((string) $config['charset']);
        self::$connection = $conn;

        return self::$connection;
    }

    public static function close(): void
    {
        if (self::$connection instanceof mysqli) {
            self::$connection->close();
            self::$connection = null;
        }
    }
}



