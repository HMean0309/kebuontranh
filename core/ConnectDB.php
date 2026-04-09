<?php

class connectDB
{
    public mysqli $conn;

    public function __construct()
    {
        $this->conn = Database::connection();
    }

    public function query(string $sql): mysqli_result
    {
        $result = $this->conn->query($sql);
        if (!$result instanceof mysqli_result) {
            throw new RuntimeException('Loi truy van: ' . $this->conn->error . ' | SQL: ' . $sql);
        }

        return $result;
    }

    public function execute(string $sql): bool
    {
        return (bool) $this->conn->query($sql);
    }

    public function close(): void
    {
        // Shared connection lifecycle is handled by Database singleton.
    }

    public function selectAll(string $tableName): mysqli_result
    {
        $sql = 'SELECT * FROM ' . $tableName;
        return $this->query($sql);
    }
}

