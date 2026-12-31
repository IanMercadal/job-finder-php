<?php

declare(strict_types=1);

namespace App\Tests;

use App\Access;
use PHPUnit\Framework\TestCase;

final class AccessTest extends TestCase
{
    private const ROLES = [null, Access::EMPLOYEE, Access::COMPANY, Access::ADMIN];

    /** Fails when a new page is added to public/ and nobody decides who can open it. */
    public function testEveryPageHasARule(): void
    {
        foreach (glob(dirname(__DIR__) . '/public/*.php') as $file) {
            $page = basename($file);
            $allowed = array_filter(self::ROLES, fn ($role) => Access::allows($page, $role));

            $this->assertNotEmpty($allowed, "$page is not in App\\Access");
        }
    }

    public function testPrivatePagesBelongToOneRole(): void
    {
        $pages = [
            'profile.php' => Access::EMPLOYEE,
            'candidatures.php' => Access::EMPLOYEE,
            'company_jobs.php' => Access::COMPANY,
            'create_job.php' => Access::COMPANY,
            'edit_job.php' => Access::COMPANY,
            'candidates.php' => Access::COMPANY,
            'candidate.php' => Access::COMPANY,
            'company_profile.php' => Access::COMPANY,
            'admin_users.php' => Access::ADMIN,
            'admin_jobs.php' => Access::ADMIN,
            'admin_lists.php' => Access::ADMIN,
        ];

        foreach ($pages as $page => $owner) {
            foreach (self::ROLES as $role) {
                $this->assertSame($role === $owner, Access::allows($page, $role), "$page for " . ($role ?? 'visitor'));
            }
        }
    }

    public function testUnknownPagesAreBlocked(): void
    {
        foreach (self::ROLES as $role) {
            $this->assertFalse(Access::allows('new_page.php', $role));
        }
    }

    public function testMenusOnlyLinkToAllowedPages(): void
    {
        foreach (self::ROLES as $role) {
            foreach (Access::menu($role) as [$page]) {
                $this->assertTrue(Access::allows($page, $role));
            }
        }
    }
}
