<?php
namespace Arsip\Services;

use Arsip\Models\{MasterRepository, MasterSection};
use DomainException;
use PDO;
use PDOException;

final readonly class MasterWriter
{
    public function __construct(private MasterRepository $repo) {}

    public function change(?int $id, array $input, array $actor, string $ip, bool $delete = false): void
    {
        $table = $this->repo->section->value;
        $db = $this->repo->db;
        $db->beginTransaction();
        try {
            $lock = $db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
            if ($this->repo->section === MasterSection::Users) {
                // Recheck the acting admin after earlier account changes have committed.
                $adminRole = $this->repo->query("SELECT id FROM roles WHERE name='super_admin'".$lock)->fetchColumn();
                $current = $this->repo->record((int)$actor['id'],true);
                if (!$current || !$current['is_active'] || (int)$current['role_id'] !== (int)$adminRole) {
                    throw new DomainException('Akun Anda sudah tidak memiliki akses pengelolaan pengguna.');
                }
            }
            // Serialize hierarchy changes, including competing moves of two branches.
            $parents = [];
            if ($this->repo->section->hierarchical()) {
                $parents = $this->repo->query("SELECT id,parent_id FROM $table ORDER BY id".$lock)->fetchAll(PDO::FETCH_KEY_PAIR);
            }
            if ($id !== null && !$this->repo->record($id,true)) {
                throw new DomainException('Data sudah tidak tersedia.');
            }
            if ($delete) {
                if ($table === 'users' && $id === (int)$actor['id']) {
                    throw new DomainException('Akun yang sedang Anda gunakan tidak dapat dihapus.');
                }
                $this->repo->query("DELETE FROM $table WHERE id=?", [$id]);
                $action = 'delete';
            } else {
                $data = $this->values($input,$id,$actor);
                $parent = $data['parent_id'] ?? null;
                $seen = [];
                while ($parent !== null) {
                    if ((int)$parent === $id || isset($seen[$parent])) {
                        throw new DomainException('Induk tidak boleh berada di dalam cabang yang sedang diubah.');
                    }
                    $seen[$parent] = true;
                    $parent = $parents[$parent] ?? null;
                }
                $columns = array_keys($data);
                if ($id === null) {
                    $slots = implode(',',array_fill(0,count($columns),'?'));
                    $this->repo->query("INSERT INTO $table (".implode(',',$columns).") VALUES ($slots)", array_values($data));
                    $id = (int)$db->lastInsertId();
                    $action = 'create';
                } else {
                    $set = implode('=?,',$columns).'=?';
                    $this->repo->query("UPDATE $table SET $set WHERE id=?", [...array_values($data),$id]);
                    $action = 'update';
                }
            }
            $this->repo->query('INSERT INTO audit_logs (user_id,action,ip_address,metadata) VALUES (?,?,?,?)',
                [$actor['id'],$action,$ip,json_encode(['table'=>$table,'record_id'=>$id],JSON_THROW_ON_ERROR)]);
            $db->commit();
        } catch (\Throwable $error) {
            $db->rollBack();
            if ($error instanceof PDOException && $error->getCode() === '23000') {
                throw new DomainException($delete ? 'Data masih digunakan dan tidak dapat dihapus.' : 'Kode atau email sudah digunakan, atau data terkait sudah tidak tersedia.');
            }
            throw $error;
        }
    }

    private function values(array $input, ?int $id, array $actor): array
    {
        $text = static function (string $key, string $label, int $max, bool $required = true) use ($input): string {
            $raw = $input[$key] ?? '';
            if (!is_string($raw) || mb_strlen(trim($raw)) > $max || ($required && trim($raw) === '')) {
                throw new DomainException("$label harus diisi dengan benar (maksimal $max karakter).");
            }
            return trim($raw);
        };
        $number = static function (string $key, string $label, int $min, int $max, bool $optional = false) use ($input): ?int {
            $raw = $input[$key] ?? '';
            if ($optional && $raw === '') {
                return null;
            }
            $val = filter_var($raw,FILTER_VALIDATE_INT,['options'=>['min_range'=>$min,'max_range'=>$max]]);
            if ($val === false) {
                throw new DomainException("$label tidak valid.");
            }
            return $val;
        };
        $section = $this->repo->section;
        $data = ['name'=>$text('name','Nama',150)];
        if ($section->hierarchical()) {
            $data['code'] = $text('code','Kode',$section === MasterSection::Units ? 20 : 30);
            $data['parent_id'] = $number('parent_id','Induk',1,PHP_INT_MAX,true);
            if ($section === MasterSection::Classifications) {
                $data['retention_schedule_id'] = $number('retention_schedule_id','Jadwal retensi',1,PHP_INT_MAX,true);
            }
        } elseif ($section === MasterSection::Schedules) {
            $data['active_years'] = $number('active_years','Masa aktif',0,4294967295);
            $data['inactive_years'] = $number('inactive_years','Masa inaktif',0,4294967295);
            $disposition = $text('final_disposition','Nasib akhir',20);
            if (!isset(MasterSection::DISPOSITIONS[$disposition])) {
                throw new DomainException('Pilih nasib akhir yang tersedia.');
            }
            $data['final_disposition'] = $disposition;
            $data['notes'] = $text('notes','Catatan',16000,false);
        } else {
            $data['email'] = $text('email','Email',150);
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                throw new DomainException('Masukkan alamat email yang valid.');
            }
            $data['role_id'] = $number('role_id','Peran',1,PHP_INT_MAX);
            $data['unit_id'] = $number('unit_id','Unit kerja',1,PHP_INT_MAX);
            $data['is_active'] = $number('is_active','Status akun',0,1);
            $role = $this->repo->query('SELECT name FROM roles WHERE id=?',[$data['role_id']])->fetchColumn();
            if (!isset(\Arsip\Policies\WorkspacePolicy::ROLES[$role])) {
                throw new DomainException('Pilih peran yang tersedia.');
            }
            if ($id === (int)$actor['id'] && (!$data['is_active'] || $role !== 'super_admin')) {
                throw new DomainException('Pertahankan peran Super Admin dan status aktif pada akun Anda sendiri.');
            }
            $password = $input['password'] ?? '';
            $confirmation = $input['password_confirmation'] ?? '';
            if ($id === null || $password !== '' || $confirmation !== '') {
                if (!is_string($password) || mb_strlen($password)<12 || strlen($password)>72 || str_contains($password,"\0") || $password !== $confirmation) {
                    throw new DomainException('Isi kata sandi dan konfirmasi yang sama, minimal 12 karakter dan maksimal 72 byte.');
                }
                $data['password_hash'] = password_hash($password,PASSWORD_DEFAULT);
            }
        }
        return $data;
    }
}
