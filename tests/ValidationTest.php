<?php

declare(strict_types=1);

namespace App\Tests;

use App\Validation;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ValidationTest extends TestCase
{
    #[DataProvider('passwords')]
    public function testPassword(string $password, bool $isValid): void
    {
        $this->assertSame($isValid, Validation::password($password) === null);
    }

    public static function passwords(): array
    {
        return [
            'valid' => ['Abcdef1*', true],
            'short' => ['Abc1*', false],
            'no capital letter' => ['abcdef1*', false],
            'no number' => ['Abcdefg*', false],
            'no symbol' => ['Abcdefg1', false],
            'longer than bcrypt allows' => ['Aa1*' . str_repeat('x', 70), false],
        ];
    }

    public function testRegistrationReportsEachField(): void
    {
        $errors = Validation::registration([
            'role' => 'admin',
            'name' => '',
            'surname' => str_repeat('x', 51),
            'email' => 'not-an-email',
            'password' => 'Abcdef1*',
            'repassword' => 'Abcdef2*',
        ]);

        $this->assertSame(['name', 'surname', 'email', 'role', 'repassword'], array_keys($errors));
    }
}
