<?php

declare(strict_types=1);

namespace App;

use PDO;

/** Runs a query one page at a time. */
final class Paginator
{
    /**
     * @param string $from everything between FROM and ORDER BY, with a placeholder for each value
     * @return array{items: array, total: int, page: int, pages: int}
     */
    public static function run(
        PDO $db,
        string $columns,
        string $from,
        array $values,
        string $order,
        int $page,
        int $perPage = 10
    ): array {
        $count = $db->prepare("SELECT COUNT(*) FROM $from");
        $count->execute($values);
        $total = (int) $count->fetchColumn();

        // A page that does not exist becomes the first or the last one.
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $pages);
        $offset = ($page - 1) * $perPage;

        $query = $db->prepare("SELECT $columns FROM $from ORDER BY $order LIMIT $perPage OFFSET $offset");
        $query->execute($values);

        return ['items' => $query->fetchAll(), 'total' => $total, 'page' => $page, 'pages' => $pages];
    }
}
