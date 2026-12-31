<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Experience
{
    public function __construct(private PDO $db)
    {
    }

    public function forUser(int $userId): array
    {
        $query = $this->db->prepare(
            'SELECT e.id, e.company_name, e.date_start, e.date_end, e.description, p.name AS profession
             FROM experiences e
             JOIN professions p ON p.id = e.profession_id
             WHERE e.user_id = ?
             ORDER BY e.date_end IS NULL DESC, e.date_end DESC, e.date_start DESC'
        );
        $query->execute([$userId]);

        return $query->fetchAll();
    }

    /** Calendar months worked in a list of experiences. Jobs held at the same time count once. */
    public static function months(array $experiences): int
    {
        $months = [];
        foreach ($experiences as $item) {
            $start = self::monthNumber($item['date_start']);
            $end = self::monthNumber($item['date_end'] ?? date('Y-m-d'));
            $months += array_flip(range($start, $end));
        }

        return count($months);
    }

    private static function monthNumber(string $date): int
    {
        return (int) substr($date, 0, 4) * 12 + (int) substr($date, 5, 2);
    }

    public function create(int $userId, array $data): void
    {
        $this->db->prepare(
            'INSERT INTO experiences (user_id, profession_id, company_name, date_start, date_end, description)
             VALUES (?, ?, ?, ?, ?, ?)'
        )->execute([
            $userId,
            $data['profession_id'],
            $data['company_name'],
            $data['date_start'],
            $data['date_end'] ?: null,
            $data['description'],
        ]);
    }

    public function delete(int $id, int $userId): void
    {
        $this->db->prepare('DELETE FROM experiences WHERE id = ? AND user_id = ?')->execute([$id, $userId]);
    }
}
