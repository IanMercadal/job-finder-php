<?php

declare(strict_types=1);

namespace App;

use App\Models\Job;

/** Turns the query string of a job search into filters that are safe to use. Unknown values are ignored. */
final class JobFilters
{
    /** Years of experience: label, minimum and maximum. */
    public const EXPERIENCE = [
        '0' => ['No experience', 0, 0],
        '1-3' => ['1 - 3 years', 1, 3],
        '3-5' => ['3 - 5 years', 3, 5],
        '5+' => ['5 or more years', 5, null],
    ];

    private function __construct(
        public readonly string $company,
        public readonly string $location,
        public readonly int $sector,
        public readonly int $profession,
        public readonly int $type,
        public readonly string $status,
        public readonly int $technology,
        public readonly string $experience,
        public readonly int $language,
        public readonly string $level,
    ) {
    }

    public static function fromQuery(array $query): self
    {
        $language = positive_int($query['language'] ?? null);

        return new self(
            self::text($query['company'] ?? ''),
            self::text($query['location'] ?? ''),
            positive_int($query['sector'] ?? null),
            positive_int($query['profession'] ?? null),
            positive_int($query['type'] ?? null),
            self::option($query['status'] ?? '', Job::STATUSES),
            positive_int($query['technology'] ?? null),
            self::option($query['experience'] ?? '', self::EXPERIENCE),
            $language,
            // A level means nothing without a language.
            $language ? self::option($query['level'] ?? '', Job::LANGUAGE_LEVELS) : '',
        );
    }

    /** @return array{?int, ?int} minimum and maximum years, null when there is no limit */
    public function experienceRange(): array
    {
        [, $min, $max] = self::EXPERIENCE[$this->experience] ?? [null, null, null];

        return [$min, $max];
    }

    /** Active filters only, to build links that keep the current search. */
    public function toQuery(): array
    {
        return array_filter(get_object_vars($this), fn ($value) => $value !== 0 && $value !== '');
    }

    private static function text(mixed $value): string
    {
        return mb_substr(trim(clean_text($value)), 0, 50);
    }

    private static function option(mixed $value, array $options): string
    {
        return is_string($value) && array_key_exists($value, $options) ? $value : '';
    }
}
