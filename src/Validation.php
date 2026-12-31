<?php

declare(strict_types=1);

namespace App;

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
}
