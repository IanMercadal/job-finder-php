<?php

declare(strict_types=1);

namespace App\Tests;

use App\Models\Experience;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ExperienceTest extends TestCase
{
    #[DataProvider('histories')]
    public function testCountsMonthsWorked(int $expected, array ...$dates): void
    {
        $this->assertSame($expected, Experience::months(self::experiences($dates)));
    }

    public static function histories(): array
    {
        return [
            'nothing yet' => [0],
            'first and last month count' => [7, ['2024-03-01', '2024-09-30']],
            'one day' => [1, ['2024-03-05', '2024-03-05']],
            'across years' => [28, ['2021-09-15', '2023-12-31']],
            'a gap does not count' => [4, ['2023-01-01', '2023-02-28'], ['2023-06-01', '2023-07-31']],
            'two jobs at the same time count once' => [12, ['2023-01-01', '2023-12-31'], ['2023-03-01', '2023-08-31']],
            'overlap in one month' => [6, ['2023-01-01', '2023-03-10'], ['2023-03-15', '2023-06-30']],
        ];
    }

    public function testCurrentJobCountsUntilToday(): void
    {
        $start = date('Y-m-01', strtotime('first day of -5 months'));

        $this->assertSame(6, Experience::months(self::experiences([[$start, null]])));
    }

    public function testMonthsAreReadable(): void
    {
        $this->assertSame('None', format_months(0));
        $this->assertSame('1 month', format_months(1));
        $this->assertSame('1 year', format_months(12));
        $this->assertSame('2 years, 4 months', format_months(28));
    }

    private static function experiences(array $dates): array
    {
        return array_map(fn ($pair) => ['date_start' => $pair[0], 'date_end' => $pair[1]], $dates);
    }
}
