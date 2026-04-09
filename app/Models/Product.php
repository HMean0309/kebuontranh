<?php

final class Product
{
    public function findById(int $id): ?array
    {
        $conn = Database::connection();
        $stmt = $conn->prepare('SELECT * FROM tranh WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        return $row ?: null;
    }
}

