<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

/** Stops anyone who tries many passwords. Old attempts are deleted, so the IP addresses are not kept. */
final class LoginAttempt
{
    public const MINUTES = 15;

    private const MAX_PER_EMAIL_AND_IP = 5;

    /** One password tried on many accounts. */
    private const MAX_PER_IP = 20;

    /** One account tried from many places. It is high, so nobody can easily lock the account of someone else. */
    private const MAX_PER_EMAIL = 50;

    public function __construct(private PDO $db)
    {
    }

    /** Writes the attempt down. Returns false when there are too many, and then the password must not be checked. */
    public function start(string $email, string $ip): bool
    {
        $email = mb_substr($email, 0, 255);
        $this->db->exec('DELETE FROM login_attempts WHERE created_at < NOW() - INTERVAL ' . self::MINUTES . ' MINUTE');

        // It is saved before counting, so many attempts at the same time cannot pass together.
        $this->db->prepare('INSERT INTO login_attempts (email, ip) VALUES (?, ?)')->execute([$email, $ip]);
        $id = $this->db->lastInsertId();

        $query = $this->db->prepare(
            'SELECT SUM(email = ? AND ip = ?) <= ? AND SUM(ip = ?) <= ? AND SUM(email = ?) <= ? FROM login_attempts'
        );
        $query->execute([$email, $ip, self::MAX_PER_EMAIL_AND_IP, $ip, self::MAX_PER_IP, $email, self::MAX_PER_EMAIL]);

        if ($query->fetchColumn()) {
            return true;
        }

        // Only real attempts count. If not, to keep trying would make the wait endless.
        $this->db->prepare('DELETE FROM login_attempts WHERE id = ?')->execute([$id]);

        return false;
    }

    /** After a right password, the previous mistakes are forgotten. */
    public function clear(string $email, string $ip): void
    {
        $this->db->prepare('DELETE FROM login_attempts WHERE email = ? AND ip = ?')->execute([$email, $ip]);
    }
}
