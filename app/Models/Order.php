<?php

final class Order
{
    public function findById(int $id): ?array
    {
        $conn = Database::connection();
        $stmt = $conn->prepare('SELECT * FROM donhang WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        return $row ?: null;
    }
}

