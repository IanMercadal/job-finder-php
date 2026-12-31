<?php

declare(strict_types=1);

namespace App\Models;

use App\JobFilters;
use App\Paginator;
use PDO;
use Throwable;

final class Job
{
    /** Levels of the Common European Framework of Reference (CEFR). */
    public const LANGUAGE_LEVELS = [
        'A1' => 'Beginner',
        'A2' => 'Elementary',
        'B1' => 'Intermediate',
        'B2' => 'Upper intermediate',
        'C1' => 'Advanced',
        'C2' => 'Proficient',
    ];

    /** Label and CSS class of each status. The view job_details decides the status of a job. */
    public const STATUSES = [
        'active' => ['Active', 'tag-success'],
        'closed' => ['Closed', 'tag-danger'],
        'blocked' => ['Blocked', 'tag-danger'],
        'company_blocked' => ['Company blocked', 'tag-danger'],
    ];

    public function __construct(private PDO $db)
    {
    }

    /**
     * Jobs that anyone can see.
     *
     * @return array{items: array, total: int, page: int, pages: int}
     */
    public function search(JobFilters $filters, int $page): array
    {
        [$where, $values] = $this->conditions($filters);

        return $this->paginate("j.is_visible = 1 AND $where", $values, 'j.is_active DESC, j.created_at DESC, j.id DESC', $page);
    }

    /** Every job, blocked ones included, for the admin. */
    public function all(JobFilters $filters, int $page): array
    {
        [$where, $values] = $this->conditions($filters);

        return $this->paginate($where, $values, 'j.created_at DESC, j.id DESC', $page);
    }

    /** Companies with jobs, to suggest them in the search form of the admin. */
    public function companies(): array
    {
        return $this->db->query('SELECT DISTINCT company FROM job_details ORDER BY company')
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    /** Places with visible jobs, to suggest them in the search forms. */
    public function locations(): array
    {
        return $this->db->query('SELECT DISTINCT location FROM job_details WHERE is_visible = 1 ORDER BY location')
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    private function paginate(string $where, array $values, string $order, int $page): array
    {
        return Paginator::run($this->db, 'j.*', "job_details j WHERE $where", $values, $order, $page);
    }

    public function find(int $id): ?array
    {
        $query = $this->db->prepare('SELECT * FROM job_details WHERE id = ?');
        $query->execute([$id]);

        return $query->fetch() ?: null;
    }

    /** The newest open jobs, for the home page. */
    public function latest(): array
    {
        return $this->db->query(
            'SELECT * FROM job_details WHERE is_visible = 1 AND is_active = 1 ORDER BY created_at DESC, id DESC LIMIT 6'
        )->fetchAll();
    }

    /** @return array{jobs: int, companies: int, salary: ?int} open jobs, companies that have them and average salary */
    public function countOpen(): array
    {
        return $this->db->query(
            'SELECT COUNT(*) AS jobs, COUNT(DISTINCT company_id) AS companies, CAST(AVG(salary) AS UNSIGNED) AS salary
             FROM job_details
             WHERE is_visible = 1 AND is_active = 1'
        )->fetch();
    }

    /** Open jobs for the same position. The ones that share more technologies come first. */
    public function similar(array $job): array
    {
        $query = $this->db->prepare(
            'SELECT j.*
             FROM job_details j
             WHERE j.profession_id = ? AND j.id <> ? AND j.is_visible = 1 AND j.is_active = 1
             ORDER BY (SELECT COUNT(*)
                       FROM job_technology theirs
                       JOIN job_technology mine ON mine.technology_id = theirs.technology_id AND mine.job_id = ?
                       WHERE theirs.job_id = j.id) DESC, j.created_at DESC, j.id DESC
             LIMIT 3'
        );
        $query->execute([$job['profession_id'], $job['id'], $job['id']]);

        return $query->fetchAll();
    }

    /** All the jobs of a company, with the number of candidates of each one. */
    public function forCompany(int $companyId): array
    {
        $query = $this->db->prepare(
            'SELECT j.*,
                    (SELECT COUNT(*) FROM applications a
                     JOIN users u ON u.id = a.user_id AND u.is_blocked = 0
                     WHERE a.job_id = j.id) AS candidates
             FROM job_details j
             WHERE j.company_id = ?
             ORDER BY j.is_active DESC, j.created_at DESC, j.id DESC'
        );
        $query->execute([$companyId]);

        return $query->fetchAll();
    }

    /** @return array<string, string> required level indexed by language name */
    public function languages(int $id): array
    {
        $query = $this->db->prepare(
            'SELECT l.name, jl.level
             FROM job_language jl
             JOIN languages l ON l.id = jl.language_id
             WHERE jl.job_id = ?
             ORDER BY jl.level DESC, l.name'
        );
        $query->execute([$id]);

        return $query->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    /** Data for the edit form, or null when the job belongs to another company. */
    public function findForEdit(int $id, int $companyId): ?array
    {
        $query = $this->db->prepare(
            'SELECT profession_id, type_id, salary, experience, description FROM jobs WHERE id = ? AND company_id = ?'
        );
        $query->execute([$id, $companyId]);
        $job = $query->fetch();

        if (!$job) {
            return null;
        }

        $technologies = $this->db->prepare('SELECT technology_id FROM job_technology WHERE job_id = ?');
        $technologies->execute([$id]);
        $languages = $this->db->prepare('SELECT language_id, level FROM job_language WHERE job_id = ?');
        $languages->execute([$id]);

        return $job + [
            'technologies' => $technologies->fetchAll(PDO::FETCH_COLUMN),
            'languages' => $languages->fetchAll(PDO::FETCH_KEY_PAIR),
        ];
    }

    /** Creates a job, or updates it when it has an id. Saves everything or nothing. */
    public function save(?int $id, int $companyId, array $data): int
    {
        $sql = $id === null
            ? 'INSERT INTO jobs (profession_id, type_id, salary, experience, description, company_id)
               VALUES (?, ?, ?, ?, ?, ?)'
            : 'UPDATE jobs
               SET profession_id = ?, type_id = ?, salary = ?, experience = ?, description = ?
               WHERE company_id = ? AND id = ?';
        $values = [
            $data['profession_id'],
            $data['type_id'],
            $data['salary'],
            $data['experience'],
            $data['description'],
            $companyId,
        ];

        $this->db->beginTransaction();

        try {
            $this->db->prepare($sql)->execute($id === null ? $values : [...$values, $id]);

            if ($id === null) {
                $id = (int) $this->db->lastInsertId();
            } else {
                $this->db->prepare('DELETE FROM job_technology WHERE job_id = ?')->execute([$id]);
                $this->db->prepare('DELETE FROM job_language WHERE job_id = ?')->execute([$id]);
            }

            $technology = $this->db->prepare('INSERT INTO job_technology (job_id, technology_id) VALUES (?, ?)');
            foreach ($data['technologies'] as $technologyId) {
                $technology->execute([$id, $technologyId]);
            }

            $language = $this->db->prepare('INSERT INTO job_language (job_id, language_id, level) VALUES (?, ?, ?)');
            foreach ($data['languages'] as $languageId => $level) {
                $language->execute([$id, $languageId, $level]);
            }

            $this->db->commit();

            return $id;
        } catch (Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }

    public function setActive(int $id, int $companyId, bool $isActive): void
    {
        $this->db->prepare('UPDATE jobs SET is_active = ? WHERE id = ? AND company_id = ?')
            ->execute([(int) $isActive, $id, $companyId]);
    }

    /** Set by an admin. The company cannot undo it. */
    public function setBlocked(int $id, bool $isBlocked): void
    {
        $this->db->prepare('UPDATE jobs SET is_blocked = ? WHERE id = ?')->execute([(int) $isBlocked, $id]);
    }

    /** @return array{string, array} SQL conditions and their values */
    private function conditions(JobFilters $filters): array
    {
        $where = ['1 = 1'];
        $values = [];

        foreach (['company' => $filters->company, 'location' => $filters->location] as $column => $text) {
            if ($text !== '') {
                $where[] = "j.$column LIKE ?";
                $values[] = like($text);
            }
        }

        $exact = [
            'sector_id' => $filters->sector,
            'profession_id' => $filters->profession,
            'type_id' => $filters->type,
            'status' => $filters->status,
        ];
        foreach (array_filter($exact) as $column => $value) {
            $where[] = "j.$column = ?";
            $values[] = $value;
        }

        [$min, $max] = $filters->experienceRange();
        if ($min !== null) {
            $where[] = 'j.experience >= ?';
            $values[] = $min;
        }
        if ($max !== null) {
            $where[] = 'j.experience <= ?';
            $values[] = $max;
        }

        // EXISTS keeps the other technologies and languages of the job in the result.
        if ($filters->technology) {
            $where[] = 'EXISTS (SELECT 1 FROM job_technology jt WHERE jt.job_id = j.id AND jt.technology_id = ?)';
            $values[] = $filters->technology;
        }
        if ($filters->language) {
            // With a level, only jobs that ask for that level or a lower one. CEFR levels sort as text.
            $where[] = 'EXISTS (SELECT 1 FROM job_language jl
                                WHERE jl.job_id = j.id AND jl.language_id = ? AND CAST(jl.level AS CHAR) <= ?)';
            array_push($values, $filters->language, $filters->level ?: 'C2');
        }

        return [implode(' AND ', $where), $values];
    }
}
