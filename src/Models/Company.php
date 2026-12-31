<?php

declare(strict_types=1);

namespace App\Models;

use App\Paginator;
use PDO;

final class Company
{
    private const PER_PAGE = 9;

    private const TILE = 'c.id, c.name, c.location, s.name AS sector,
        (SELECT COUNT(*) FROM jobs j
         WHERE j.company_id = c.id AND j.is_active = 1 AND j.is_blocked = 0) AS open_jobs';

    // The companies of blocked users are not listed.
    private const LISTED = 'companies c
        JOIN sectors s ON s.id = c.sector_id
        JOIN users u ON u.id = c.user_id AND u.is_blocked = 0';

    public function __construct(private PDO $db)
    {
    }

    public function all(int $page): array
    {
        return Paginator::run($this->db, self::TILE, self::LISTED, [], 'c.name, c.id', $page, self::PER_PAGE);
    }

    /** The companies with more open jobs, for the home page. */
    public function hiring(): array
    {
        return $this->db->query(
            'SELECT ' . self::TILE . ' FROM ' . self::LISTED . ' HAVING open_jobs > 0 ORDER BY open_jobs DESC, c.name, c.id LIMIT 3'
        )->fetchAll();
    }

    public function find(int $id): ?array
    {
        $query = $this->db->prepare(
            'SELECT c.*, s.name AS sector
             FROM companies c
             JOIN sectors s ON s.id = c.sector_id
             JOIN users u ON u.id = c.user_id AND u.is_blocked = 0
             WHERE c.id = ?'
        );
        $query->execute([$id]);

        return $query->fetch() ?: null;
    }
}
