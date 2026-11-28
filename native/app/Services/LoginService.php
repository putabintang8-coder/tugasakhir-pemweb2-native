<?php
namespace Arsip\Services;

use Arsip\Models\UserRepository;
use PDO;

final readonly class LoginService
{
    public function __construct(private PDO $db) {}

    public function attempt(string $email, string $password, string $ip): array
    {
        $bucket = hash('sha256', $ip);
        $now = time();
        $this->db->beginTransaction();
        try {
            $this->db->prepare('DELETE FROM login_limits WHERE expires_at <= ?')->execute([$now]);
            $this->db->prepare('INSERT INTO login_limits (bucket, attempts, expires_at) VALUES (?, 1, ?)
                ON DUPLICATE KEY UPDATE attempts=attempts+1')->execute([$bucket, $now + 300]);
            $count = $this->db->prepare('SELECT attempts FROM login_limits WHERE bucket=?');
            $count->execute([$bucket]);
            $limited = (int)$count->fetchColumn() > 10;
            $this->db->commit();
        } catch (\Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
        if ($limited) {
            return [429, null];
        }
        $user = (new UserRepository($this->db))->credentials($email);
        // Dummy bcrypt hash keeps unknown accounts on the same verification path.
        $valid = password_verify($password, $user['password_hash'] ?? '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.');
        if (!$valid || !$user || !$user['is_active']) {
            return [422, null];
        }
        $this->db->beginTransaction();
        try {
            $this->db->prepare('UPDATE users SET last_login_at=CURRENT_TIMESTAMP WHERE id=?')->execute([$user['id']]);
            $this->db->prepare("INSERT INTO audit_logs (user_id, action, ip_address) VALUES (?, 'login', ?)")->execute([$user['id'], $ip]);
            $this->db->prepare('UPDATE login_limits SET attempts=GREATEST(CAST(attempts AS SIGNED)-1, 0) WHERE bucket=?')->execute([$bucket]);
            $this->db->commit();
        } catch (\Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
        return [200, (int)$user['id']];
    }
}
