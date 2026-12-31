<?php

declare(strict_types=1);

namespace App;

use App\Models\Job;
use DateTime;

/** Form rules. Every form method returns the errors indexed by field, or an empty array. */
final class Validation
{
    public static function registration(array $data): array
    {
        // An admin account can never be created from the form.
        $isRoleValid = in_array($data['role'], [Access::EMPLOYEE, Access::COMPANY], true);

        return self::contact($data) + array_filter([
            'role' => $isRoleValid ? null : 'Choose what you want to do.',
            'password' => self::password($data['password']),
            'repassword' => $data['password'] === $data['repassword'] ? null : 'The passwords do not match.',
        ]);
    }

    public static function contact(array $data): array
    {
        return array_filter([
            'name' => self::text($data['name'], 50),
            'surname' => self::text($data['surname'], 50),
            'email' => self::email($data['email']),
        ]);
    }

    public static function profile(array $data, array $professions): array
    {
        return self::contact($data) + array_filter([
            'profession_id' => $data['profession_id'] ? self::choice($data['profession_id'], $professions) : null,
        ]);
    }

    public static function experience(array $data, array $professions): array
    {
        $errors = [
            'profession_id' => self::choice($data['profession_id'], $professions),
            'company_name' => self::text($data['company_name'], 50),
            'date_start' => self::date($data['date_start']),
            'date_end' => $data['date_end'] === '' ? null : self::date($data['date_end']),
            'description' => self::text($data['description'], 2000, required: false),
        ];

        if (!$errors['date_start'] && !$errors['date_end']
            && $data['date_end'] !== '' && $data['date_end'] < $data['date_start']) {
            $errors['date_end'] = 'The end date is before the start date.';
        }

        return array_filter($errors);
    }

    public static function company(array $data, array $sectors): array
    {
        return array_filter([
            'name' => self::text($data['name'], 50),
            'founded' => $data['founded'] === '' ? null : self::date($data['founded']),
            'location' => self::text($data['location'], 50),
            'employees' => $data['employees'] === '' ? null : self::number($data['employees'], 1, 1_000_000),
            'sector_id' => self::choice($data['sector_id'], $sectors),
            'description' => self::text($data['description'], 2000, required: false),
        ]);
    }

    public static function job(array $data, array $professions, array $types, array $technologies, array $languages): array
    {
        $errors = [
            'profession_id' => self::choice($data['profession_id'], $professions),
            'type_id' => self::choice($data['type_id'], $types),
            'salary' => self::number($data['salary'], 1, 1_000_000),
            'experience' => self::number($data['experience'], 0, 50),
            'description' => self::text($data['description'], 5000),
        ];

        if (!$data['technologies'] || array_diff($data['technologies'], array_keys($technologies))) {
            $errors['technologies'] = 'Choose at least one technology from the list.';
        }

        foreach ($data['languages'] as $id => $level) {
            if (!isset($languages[$id]) || !is_string($level) || !isset(Job::LANGUAGE_LEVELS[$level])) {
                $errors['languages'] = 'Choose languages and levels from the list.';
            }
        }

        return array_filter($errors);
    }

    public static function password(string $password): ?string
    {
        $isStrong = mb_strlen($password) >= 8
            && preg_match('/[A-Z]/', $password)
            && preg_match('/\d/', $password)
            && preg_match('/[^a-zA-Z\d\s]/', $password);

        if (!$isStrong) {
            return 'Use at least 8 characters, with a capital letter, a number and a symbol.';
        }

        // bcrypt ignores everything after byte 72.
        return strlen($password) > 72 ? 'The password is too long.' : null;
    }

    public static function text(string $value, int $max, bool $required = true): ?string
    {
        if ($value === '') {
            return $required ? 'This field is required.' : null;
        }

        return mb_strlen($value) > $max ? "Use $max characters at most." : null;
    }

    public static function email(string $value): ?string
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL) && strlen($value) <= 255
            ? null
            : 'Enter a valid email address.';
    }

    public static function number(string $value, int $min, int $max): ?string
    {
        $options = ['options' => ['min_range' => $min, 'max_range' => $max]];

        return filter_var($value, FILTER_VALIDATE_INT, $options) === false
            ? 'Enter a whole number between ' . number_format($min) . ' and ' . number_format($max) . '.'
            : null;
    }

    public static function date(string $value): ?string
    {
        $date = DateTime::createFromFormat('!Y-m-d', $value);

        if (!$date || $date->format('Y-m-d') !== $value) {
            return 'Enter a valid date.';
        }

        return $date > new DateTime() ? 'The date cannot be in the future.' : null;
    }

    private static function choice(int $id, array $options): ?string
    {
        return isset($options[$id]) ? null : 'Choose an option from the list.';
    }
}
