<?php

declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;
use PDO;

/** The small lists used in filters and forms. */
final class Catalog
{
    /** Tables and their labels. No other table name can reach a query. */
    public const TABLES = [
        'professions' => 'Professions',
        'technologies' => 'Technologies',
        'languages' => 'Languages',
        'job_types' => 'Job types',
        'sectors' => 'Sectors',
    ];

    /** The second one is for a MySQL user with few permissions, who gets no details. */

    public function __construct(private PDO $db)
    {
    }

    /** @return array<int, string> names indexed by id */
    public function all(string $table): array
    {
        $this->check($table);

        return $this->db->query("SELECT id, name FROM $table ORDER BY name")->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    private function check(string $table): void
    {
        if (!isset(self::TABLES[$table])) {
            throw new InvalidArgumentException("Unknown catalog: $table");
        }
    }
}
