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

    public function testExperienceCannotEndBeforeItStarts(): void
    {
        $data = ['profession_id' => 1, 'company_name' => 'Acme', 'date_start' => '2024-05-01', 'description' => ''];

        $this->assertArrayHasKey('date_end', Validation::experience($data + ['date_end' => '2024-04-30'], [1 => 'Dev']));
        $this->assertSame([], Validation::experience($data + ['date_end' => ''], [1 => 'Dev']));
    }

    public function testDateMustExist(): void
    {
        $this->assertNull(Validation::date('2024-02-29'));
        $this->assertNotNull(Validation::date('2023-02-29'));
    }

    #[DataProvider('jobLanguages')]
    public function testJobLanguages(array $languages, bool $isValid): void
    {
        $data = [
            'profession_id' => 1,
            'type_id' => 1,
            'salary' => '35000',
            'experience' => '0',
            'description' => 'A job',
            'technologies' => [1],
            'languages' => $languages,
        ];
        $errors = Validation::job($data, [1 => 'Dev'], [1 => 'Remote'], [1 => 'PHP'], [1 => 'English', 2 => 'Spanish']);

        $this->assertSame($isValid ? [] : ['languages'], array_keys($errors));
    }

    public static function jobLanguages(): array
    {
        return [
            'none is fine' => [[], true],
            'several' => [[1 => 'B2', 2 => 'C1'], true],
            'unknown language' => [[9 => 'B2'], false],
            'unknown level' => [[1 => 'Z9'], false],
            'list instead of a level' => [[1 => ['B2']], false],
        ];
    }
}
