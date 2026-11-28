<?php
use Arsip\Policies\WorkspacePolicy;

return static function (PDO $db, array $passwords): void {
    $run = static function (string $sql, array $params = []) use ($db): PDOStatement {
        $query = $db->prepare($sql);
        $query->execute($params);
        return $query;
    };
    $db->beginTransaction();
    try {
        foreach (WorkspacePolicy::ROLES as $name => $label) {
            $run('INSERT INTO roles (name,description) VALUES (?,?) ON DUPLICATE KEY UPDATE id=id', [$name,$label]);
        }
        $unitId = fn ($code) => $run('SELECT id FROM units WHERE code=?', [$code])->fetchColumn();
        foreach ([['ORG','Instansi',null],['UM','Bagian Umum','ORG'],['KEU','Keuangan','ORG']] as [$code,$name,$parent]) {
            $run('INSERT INTO units (code,name,parent_id) VALUES (?,?,?) ON DUPLICATE KEY UPDATE id=id', [$code,$name,$parent ? $unitId($parent) : null]);
        }
        foreach ([['Administrasi umum',2,3,'dinilai_kembali','UM','Administrasi'],['Dokumen keuangan',5,5,'permanen','KEU','Keuangan']] as [$name,$active,$inactive,$final,$code,$label]) {
            $schedule = $run('SELECT id FROM retention_schedules WHERE name=? ORDER BY id LIMIT 1', [$name])->fetchColumn();
            if (!$schedule) {
                $run('INSERT INTO retention_schedules (name,active_years,inactive_years,final_disposition) VALUES (?,?,?,?)', [$name,$active,$inactive,$final]);
                $schedule = $db->lastInsertId();
            }
            $run('INSERT INTO classifications (code,name,retention_schedule_id) VALUES (?,?,?) ON DUPLICATE KEY UPDATE id=id', [$code,$label,$schedule]);
        }
        $parent = $run('SELECT id,retention_schedule_id FROM classifications WHERE code=?', ['UM'])->fetch();
        $run('INSERT INTO classifications (code,name,parent_id,retention_schedule_id) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE id=id',
            ['UM.01','Surat masuk',$parent['id'],$parent['retention_schedule_id']]);
        foreach (WorkspacePolicy::ROLES as $role => $label) {
            $email = $role.'@arsip.test';
            if ($run('SELECT id FROM users WHERE email=?', [$email])->fetchColumn()) {
                continue;
            }
            $run('INSERT INTO users (role_id,unit_id,name,email,password_hash)
                SELECT id,?,?,?,? FROM roles WHERE name=?', [$unitId($role === 'staf' ? 'KEU' : 'UM'), $label, $email, password_hash($passwords[$email], PASSWORD_DEFAULT), $role]);
        }
        $db->commit();
    } catch (Throwable $error) {
        $db->rollBack();
        throw $error;
    }
};
