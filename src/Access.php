<?php

declare(strict_types=1);

namespace App;

/** Who can open each page. A page that is not listed here is blocked for everyone. */
final class Access
{
    public const EMPLOYEE = 'employee';
    public const COMPANY = 'company';
    public const ADMIN = 'admin';

    private const EVERYONE = null;

    private const PAGES = [
        'index.php' => self::EVERYONE,
        'jobs.php' => self::EVERYONE,
        'job.php' => self::EVERYONE,
        'companies.php' => self::EVERYONE,
        'company.php' => self::EVERYONE,
        'login.php' => self::EVERYONE,
        'register.php' => self::EVERYONE,
        'log_out.php' => self::EVERYONE,

        'profile.php' => self::EMPLOYEE,
        'candidatures.php' => self::EMPLOYEE,

        'company_jobs.php' => self::COMPANY,
        'create_job.php' => self::COMPANY,
        'edit_job.php' => self::COMPANY,
        'candidates.php' => self::COMPANY,
        'candidate.php' => self::COMPANY,
        'company_profile.php' => self::COMPANY,

        'admin_users.php' => self::ADMIN,
        'admin_jobs.php' => self::ADMIN,
        'admin_lists.php' => self::ADMIN,
    ];

    /** Where each role lands after the login. */
    private const START_PAGES = [
        self::EMPLOYEE => 'jobs.php',
        self::COMPANY => 'company_jobs.php',
        self::ADMIN => 'admin_users.php',
    ];

    /** Menu of each role: page, icon and label. */
    private const MENUS = [
        'visitor' => [
            ['index.php', 'home', 'Home'],
            ['jobs.php', 'briefcase', 'Jobs'],
            ['companies.php', 'companies', 'Companies'],
        ],
        self::EMPLOYEE => [
            ['index.php', 'home', 'Home'],
            ['jobs.php', 'briefcase', 'Jobs'],
            ['companies.php', 'companies', 'Companies'],
            ['candidatures.php', 'candidatures', 'Candidatures'],
            ['profile.php', 'profile', 'Profile'],
        ],
        self::COMPANY => [
            ['company_jobs.php', 'briefcase', 'My jobs'],
            ['candidates.php', 'users', 'Candidates'],
            ['company_profile.php', 'company', 'My company'],
        ],
        self::ADMIN => [
            ['admin_users.php', 'users', 'Users'],
            ['admin_jobs.php', 'briefcase', 'Jobs'],
            ['admin_lists.php', 'candidatures', 'Lists'],
        ],
    ];

    public static function allows(string $page, ?string $role): bool
    {
        if (!array_key_exists($page, self::PAGES)) {
            return false;
        }

        return self::PAGES[$page] === self::EVERYONE || self::PAGES[$page] === $role;
    }

    public static function menu(?string $role): array
    {
        return self::MENUS[$role ?? 'visitor'];
    }

    public static function startPage(string $role): string
    {
        return self::START_PAGES[$role];
    }
}
