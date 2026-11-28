<?php
namespace Arsip\Core;

use Arsip\Models\UserRepository;
use PDO;

final class Auth
{
    private ?PDO $db = null;

    public function __construct(private readonly \Closure $connect) {}

    public function db(): PDO
    {
        return $this->db ??= ($this->connect)();
    }

    public function user(): ?array
    {
        $id = $_SESSION['user_id'] ?? null;
        return $id ? (new UserRepository($this->db()))->active($id) : null;
    }
}
