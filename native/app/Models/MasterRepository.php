<?php
namespace Arsip\Models;

use PDO;
use PDOStatement;

final readonly class MasterRepository
{
    public function __construct(public PDO $db, public MasterSection $section) {}

    public function query(string $sql, array $values = []): PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($values);
        return $stmt;
    }

    public function record(int $id, bool $lock = false): ?array
    {
        $columns = $this->section === MasterSection::Users ? 'id,name,email,role_id,unit_id,is_active' : '*';
        $suffix = $lock && $this->db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
        return $this->query("SELECT $columns FROM {$this->section->value} WHERE id=?".$suffix, [$id])->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function listing(int $page): array
    {
        $pages = 1;
        if ($this->section === MasterSection::Users) {
            $pages = max(1,(int)ceil($this->query('SELECT COUNT(*) FROM users')->fetchColumn()/20));
            $page = min($page,$pages);
        }
        $sql = match ($this->section) {
            MasterSection::Users => 'SELECT u.id,u.name,u.email,u.is_active,r.name AS role,t.name AS unit FROM users u JOIN roles r ON r.id=u.role_id JOIN units t ON t.id=u.unit_id ORDER BY u.name,u.id LIMIT 20 OFFSET '.(($page-1)*20),
            MasterSection::Units => 'SELECT u.id,u.name,u.code,p.name AS parent FROM units u LEFT JOIN units p ON p.id=u.parent_id ORDER BY u.code',
            MasterSection::Schedules => 'SELECT * FROM retention_schedules ORDER BY name,id',
            MasterSection::Classifications => 'SELECT c.*,s.name AS schedule FROM classifications c LEFT JOIN retention_schedules s ON s.id=c.retention_schedule_id ORDER BY c.code',
        };
        $items = $this->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        $branches = [];
        if ($this->section === MasterSection::Classifications) {
            foreach ($items as $row) {
                $branches[$row['parent_id'] ?? 0][] = $row;
            }
        }
        return compact('items','branches','pages','page');
    }

    public function options(?int $id): array
    {
        $options = [];
        if ($this->section->hierarchical()) {
            $rows = $this->query("SELECT id,code,name FROM {$this->section->value} ORDER BY code")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $row) {
                if ((int)$row['id'] !== $id) {
                    $options['parent_id'][$row['id']] = $row['code'].' · '.$row['name'];
                }
            }
        }
        if ($this->section === MasterSection::Classifications) {
            $options['retention_schedule_id'] = $this->query('SELECT id,name FROM retention_schedules ORDER BY name,id')->fetchAll(PDO::FETCH_KEY_PAIR);
        }
        if ($this->section === MasterSection::Users) {
            foreach ($this->query('SELECT id,code,name FROM units ORDER BY code') as $row) {
                $options['unit_id'][$row['id']] = $row['code'].' · '.$row['name'];
            }
            foreach ($this->query('SELECT id,name FROM roles ORDER BY id') as $row) {
                $options['role_id'][$row['id']] = \Arsip\Policies\WorkspacePolicy::ROLES[$row['name']] ?? $row['name'];
            }
        }
        return $options;
    }
}
