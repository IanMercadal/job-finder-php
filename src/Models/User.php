<?php

declare(strict_types=1);

namespace App\Models;

use App\Paginator;
use PDO;
use PDOException;

final class User
{
    public function __construct(private PDO $db)
    {
    }

    public function find(int $id): ?array
    {
        $query = $this->db->prepare(
            'SELECT u.id, u.role, u.is_blocked, u.photo, u.name, u.surname, u.email, u.profession_id, u.is_working, u.is_looking,
                    u.description, c.id AS company_id
             FROM users u
             LEFT JOIN companies c ON c.user_id = u.id
             WHERE u.id = ?'
        );
        $query->execute([$id]);

        return $query->fetch() ?: null;
    }

    /** Returns the id, role and block of the user when the credentials are right. */
    public function authenticate(string $email, string $password): ?array
    {
        $query = $this->db->prepare('SELECT id, role, is_blocked, password FROM users WHERE email = ?');
        $query->execute([$email]);
        $user = $query->fetch();

        if (!$user) {
            // As slow as checking a password, so the time does not tell which emails have an account.
            password_hash($password, PASSWORD_DEFAULT);

            return null;
        }

        return password_verify($password, $user['password']) ? $user : null;
    }

    /** Returns false when the email is already registered. */
    public function create(string $name, string $surname, string $email, string $password, string $role): bool
    {
        return $this->saveUniqueEmail(
            'INSERT INTO users (name, surname, email, password, role) VALUES (?, ?, ?, ?, ?)',
            [$name, $surname, $email, password_hash($password, PASSWORD_DEFAULT), $role]
        );
    }

    /** Returns false when the email belongs to another user. */
    public function updateDetails(int $id, array $data): bool
    {
        return $this->saveUniqueEmail(
            'UPDATE users
             SET name = ?, surname = ?, email = ?, profession_id = ?, is_working = ?, is_looking = ?
             WHERE id = ?',
            [
                $data['name'],
                $data['surname'],
                $data['email'],
                $data['profession_id'] ?: null,
                $data['is_working'],
                $data['is_looking'],
                $id,
            ]
        );
    }

    /** Contact person of a company. Returns false when the email belongs to another user. */
    public function updateContact(int $id, array $data): bool
    {
        return $this->saveUniqueEmail(
            'UPDATE users SET name = ?, surname = ?, email = ? WHERE id = ?',
            [$data['name'], $data['surname'], $data['email'], $id]
        );
    }

    public function updatePhoto(int $id, ?string $photo): void
    {
        $this->db->prepare('UPDATE users SET photo = ? WHERE id = ?')->execute([$photo, $id]);
    }

    /** One page of users for the admin, filtered by role and by a text in the name, email or company. */
    public function search(string $role, string $text, int $page): array
    {
        return Paginator::run(
            $this->db,
            'u.id, u.role, u.is_blocked, u.name, u.surname, u.email, u.created_at, c.name AS company',
            "users u
             LEFT JOIN companies c ON c.user_id = u.id
             WHERE (? = '' OR u.role = ?)
               AND CONCAT_WS(' ', u.name, u.surname, u.email, c.name) LIKE ?",
            [$role, $role, like($text)],
            'u.role, u.name, u.surname, u.id',
            $page
        );
    }

    /** Admins cannot be blocked, so nobody can lock the site. */
    public function setBlocked(int $id, bool $isBlocked): void
    {
        $this->db->prepare("UPDATE users SET is_blocked = ? WHERE id = ? AND role <> 'admin'")
            ->execute([(int) $isBlocked, $id]);
    }

    public function updateDescription(int $id, string $description): void
    {
        $this->db->prepare('UPDATE users SET description = ? WHERE id = ?')->execute([$description, $id]);
    }

    private function saveUniqueEmail(string $sql, array $values): bool
    {
        try {
            $this->db->prepare($sql)->execute($values);

            return true;
        } catch (PDOException $error) {
            if (is_duplicate_key($error)) {
                return false;
            }
            throw $error;
        }
    }
}
