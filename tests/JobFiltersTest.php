<?php

declare(strict_types=1);

namespace App\Tests;

use App\JobFilters;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class JobFiltersTest extends TestCase
{
    public function testReadsEveryFilter(): void
    {
        $query = [
            'company' => ' Polder ',
            'location' => 'Cádiz',
            'sector' => '4',
            'profession' => '2',
            'type' => '3',
            'status' => 'company_blocked',
            'technology' => '7',
            'experience' => '1-3',
            'language' => '3',
            'level' => 'B1',
        ];

        $this->assertEquals(
            ['company' => 'Polder', 'sector' => 4, 'profession' => 2, 'type' => 3, 'technology' => 7, 'language' => 3] + $query,
            JobFilters::fromQuery($query)->toQuery()
        );
    }

    #[DataProvider('invalidQueries')]
    public function testIgnoresInvalidValues(array $query): void
    {
        $this->assertSame([], JobFilters::fromQuery($query)->toQuery());
    }

    public static function invalidQueries(): array
    {
        return [
            'empty fields' => [['company' => ' ', 'location' => '', 'profession' => '', 'status' => '', 'language' => '']],
            'SQL injection' => [['profession' => '1 OR 1=1', 'technology' => '1) UNION SELECT 1 -- ']],
            'negative id' => [['profession' => '-1']],
            'unknown range' => [['experience' => '1-99']],
            'unknown status' => [['status' => 'deleted']],
            'lists instead of text' => [['company' => ['a'], 'profession' => ['1'], 'status' => ['active'], 'level' => ['B1']]],
            'level without language' => [['level' => 'B1']],
        ];
    }

    #[DataProvider('experienceRanges')]
    public function testExperienceRange(string $option, ?int $min, ?int $max): void
    {
        $this->assertSame([$min, $max], JobFilters::fromQuery(['experience' => $option])->experienceRange());
    }

    public static function experienceRanges(): array
    {
        return [
            'any' => ['', null, null],
            'none' => ['0', 0, 0],
            'one to three' => ['1-3', 1, 3],
            'three to five' => ['3-5', 3, 5],
            'five or more has no maximum' => ['5+', 5, null],
        ];
    }
}
