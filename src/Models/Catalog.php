<?php

declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;
use PDO;
use PDOException;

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
    private const ROW_IS_REFERENCED = [1451, 1217];

    public function __construct(private PDO $db)
    {
    }

    /** @return array<int, string> names indexed by id */
    public function all(string $table): array
    {
        $this->check($table);

        return $this->db->query("SELECT id, name FROM $table ORDER BY name")->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    /** Adds a name, or renames it when it has an id. Returns false when the name already exists. */
    public function save(string $table, int $id, string $name): bool
    {
        $this->check($table);

        try {
            if ($id) {
                $this->db->prepare("UPDATE $table SET name = ? WHERE id = ?")->execute([$name, $id]);
            } else {
                $this->db->prepare("INSERT INTO $table (name) VALUES (?)")->execute([$name]);
            }

            return true;
        } catch (PDOException $error) {
            if (is_duplicate_key($error)) {
                return false;
            }
            throw $error;
        }
    }

    /** Returns false when something is still using it. */
    public function delete(string $table, int $id): bool
    {
        $this->check($table);

        try {
            $this->db->prepare("DELETE FROM $table WHERE id = ?")->execute([$id]);

            return true;
        } catch (PDOException $error) {
            if (in_array($error->errorInfo[1] ?? null, self::ROW_IS_REFERENCED, true)) {
                return false;
            }
            throw $error;
        }
    }

    private function check(string $table): void
    {
        if (!isset(self::TABLES[$table])) {
            throw new InvalidArgumentException("Unknown catalog: $table");
        }
    }
}
