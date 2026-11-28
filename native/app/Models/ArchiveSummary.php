<?php
namespace Arsip\Models;

use PDO;

final readonly class ArchiveSummary
{
    public function __construct(private PDO $db) {}

    public function forUser(array $user): array
    {
        $where = 'a.deleted_at IS NULL';
        $params = [];
        if ($user['role'] !== 'super_admin') {
            $where .= " AND (a.confidentiality='publik'
                OR (a.confidentiality='internal' AND (a.unit_id=? OR ?='pimpinan'))
                OR (a.confidentiality='rahasia' AND (a.created_by=? OR EXISTS (
                    SELECT 1 FROM archive_access g WHERE g.archive_id=a.id AND (g.user_id=? OR g.unit_id=?)
                ))))";
            $params = [$user['unit_id'],$user['role'],$user['id'],$user['id'],$user['unit_id']];
        }
        $counts = $this->db->prepare("SELECT a.archive_type, COUNT(*) FROM archives a WHERE $where GROUP BY a.archive_type");
        $counts->execute($params);
        $recent = $this->db->prepare("SELECT a.title, a.reference_number, u.name AS unit
            FROM archives a JOIN units u ON u.id=a.unit_id WHERE $where ORDER BY a.created_at DESC, a.id DESC LIMIT 5");
        $recent->execute($params);
        return ['counts'=>$counts->fetchAll(PDO::FETCH_KEY_PAIR), 'recent'=>$recent->fetchAll(PDO::FETCH_ASSOC)];
    }
}
