<?php

final class User
{
    public function findByUsername(string $username): ?array
    {
        $conn = Database::connection();
        $stmt = $conn->prepare('SELECT * FROM taikhoan WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        return $row ?: null;
    }
}

