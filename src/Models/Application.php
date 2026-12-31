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

    private const CANDIDATES =
        'SELECT a.id, a.state, a.created_at, a.job_id, a.user_id, j.title AS job,
                u.name, u.surname, u.email, u.photo, u.description, u.is_working, u.is_looking, p.name AS profession
         FROM applications a
         JOIN job_details j ON j.id = a.job_id
         JOIN users u ON u.id = a.user_id AND u.is_blocked = 0
         LEFT JOIN professions p ON p.id = u.profession_id';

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

    /** Candidates of a company. Zero or an empty text means any job or state. */
    public function forCompany(int $companyId, int $jobId = 0, string $state = ''): array
    {
        $query = $this->db->prepare(
            self::CANDIDATES . "
             WHERE j.company_id = ? AND (? = 0 OR a.job_id = ?) AND (? = '' OR a.state = ?)
             ORDER BY a.created_at DESC, a.id DESC"
        );
        $query->execute([$companyId, $jobId, $jobId, $state, $state]);

        return $query->fetchAll();
    }

    /** One candidate, or null when they applied to another company. */
    public function findForCompany(int $id, int $companyId): ?array
    {
        $query = $this->db->prepare(self::CANDIDATES . ' WHERE a.id = ? AND j.company_id = ?');
        $query->execute([$id, $companyId]);

        return $query->fetch() ?: null;
    }

    public function setState(int $id, int $companyId, string $state): void
    {
        $this->db->prepare(
            'UPDATE applications a JOIN jobs j ON j.id = a.job_id SET a.state = ? WHERE a.id = ? AND j.company_id = ?'
        )->execute([$state, $id, $companyId]);
    }
}
