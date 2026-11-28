<?php
namespace Arsip\Models;

use PDO;

final readonly class UserRepository
{
    public function __construct(private PDO $db) {}

    public function active(int $id): ?array
    {
        $query = $this->db->prepare('SELECT u.id, u.unit_id, u.name, u.email, u.is_active, r.name AS role, t.name AS unit
            FROM users u JOIN roles r ON r.id=u.role_id JOIN units t ON t.id=u.unit_id WHERE u.id=? AND u.is_active=1');
        $query->execute([$id]);
        return $query->fetch() ?: null;
    }

    public function credentials(string $email): ?array
    {
        $query = $this->db->prepare('SELECT id, is_active, password_hash FROM users WHERE email=?');
        $query->execute([$email]);
        return $query->fetch() ?: null;
    }
}
