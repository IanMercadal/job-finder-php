<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

final class Application
{
    /** Label and CSS class of each state. */
    public const STATES = [
        'processing' => ['Processing', 'tag-warning'],
        'advancing' => ['Advancing', 'tag-info'],
        'hired' => ['Hired', 'tag-success'],
        'rejected' => ['Rejected', 'tag-danger'],
    ];

    public function __construct(private PDO $db)
    {
    }

    /** Returns false when the user had already applied. */
    public function create(int $jobId, int $userId): bool
    {
        try {
            $this->db->prepare('INSERT INTO applications (job_id, user_id) VALUES (?, ?)')->execute([$jobId, $userId]);

            return true;
        } catch (PDOException $error) {
            if (is_duplicate_key($error)) {
                return false;
            }
            throw $error;
        }
    }

    /** State of the application of a user to a job, or null if there is none. */
    public function stateOf(int $jobId, int $userId): ?string
    {
        $query = $this->db->prepare('SELECT state FROM applications WHERE job_id = ? AND user_id = ?');
        $query->execute([$jobId, $userId]);

        return $query->fetchColumn() ?: null;
    }

    /** Jobs the user applied to, with the state of each application. */
    public function forUser(int $userId, string $state = ''): array
    {
        $query = $this->db->prepare(
            'SELECT j.*, a.state
             FROM applications a
             JOIN job_details j ON j.id = a.job_id
             WHERE a.user_id = ?' . ($state === '' ? '' : ' AND a.state = ?') . '
             ORDER BY a.created_at DESC, a.id DESC'
        );
        $query->execute($state === '' ? [$userId] : [$userId, $state]);

        return $query->fetchAll();
    }
}
