<?php

declare(strict_types=1);

// ---------- Database ----------

/** One shared connection per request. */
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $file = dirname(__DIR__) . '/config.php';
        if (!is_file($file)) {
            throw new RuntimeException('config.php is missing. Copy config.example.php to config.php.');
        }

        $config = require $file;
        $pdo = new PDO(
            "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset=utf8mb4",
            $config['user'],
            $config['password'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }

    return $pdo;
}

function is_duplicate_key(PDOException $error): bool
{
    return ($error->errorInfo[1] ?? null) === 1062;
}

/** Value for a LIKE that finds the text anywhere. The symbols % and _ are searched as they are. */
function like(string $text): string
{
    return '%' . addcslashes($text, '%_\\') . '%';
}

// ---------- Views ----------

/** Escapes a value before printing it as HTML. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Renders a page inside the shared layout. */
function view(string $name, string $title, array $data = []): void
{
    $content = render($name, $data);
    echo render('layout', ['title' => $title, 'content' => $content]);
}

/** Returns the HTML of a view. The view only sees the variables in $data. */
function render(string $name, array $data = []): string
{
    // Without named parameters, no variable here can clash with the ones of the view.
    $run = static function (): void {
        extract(func_get_arg(1));
        require func_get_arg(0);
    };

    ob_start();
    $run(dirname(__DIR__) . "/views/$name.php", $data);

    return ob_get_clean();
}

function icon(string $name, int $size = 24): string
{
    return "<svg class='icon' width='$size' height='$size' aria-hidden='true'>"
        . "<use href='images/icons.svg#$name'></use></svg>";
}

function format_date(string $date, string $format = 'j M Y'): string
{
    return date($format, strtotime($date));
}

function format_salary(int $salary): string
{
    return '$' . number_format($salary);
}

function format_experience(int $years): string
{
    return match ($years) {
        0 => 'Not required',
        1 => '1 year',
        default => "$years years",
    };
}

function format_months(int $months): string
{
    $years = intdiv($months, 12);
    $rest = $months % 12;

    return implode(', ', array_filter([
        $years ? $years . ($years === 1 ? ' year' : ' years') : '',
        $rest ? $rest . ($rest === 1 ? ' month' : ' months') : '',
    ])) ?: 'None';
}

// ---------- Requests ----------

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/** A text sent by the browser. Lists, broken characters and null bytes are never sent by a form, so they become ''. */
function clean_text(mixed $value): string
{
    return is_string($value) && mb_check_encoding($value, 'UTF-8') && !str_contains($value, "\0") ? $value : '';
}

/** Reads a text field from the submitted form. */
function input(string $key): string
{
    return trim(clean_text($_POST[$key] ?? ''));
}

/** Reads a list or group of fields from the submitted form. */
function input_array(string $key): array
{
    $value = $_POST[$key] ?? [];

    return is_array($value) ? $value : [];
}

/** Reads a positive id from a request value, or 0 when it is not valid. */
function positive_int(mixed $value): int
{
    return filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
}

function redirect(string $url): never
{
    header("Location: $url");
    exit;
}

/** Reloads the current page, keeping its filters. */
function reload(): never
{
    $query = $_SERVER['QUERY_STRING'] ?? '';
    redirect(current_page() . ($query === '' ? '' : "?$query"));
}

function not_found(): never
{
    http_response_code(404);
    view('message', 'Page not found', ['text' => 'This page does not exist or is no longer available.']);
    exit;
}

// ---------- Session ----------

/** Stores a message that is shown once, on the next page. */
function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function take_flash(): ?string
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $message;
}

function csrf_field(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));

    return "<input type='hidden' name='csrf' value='{$_SESSION['csrf']}'>";
}

function verify_csrf(): void
{
    // PHP drops the whole form when it is larger than post_max_size.
    if (!$_POST && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        http_response_code(413);
        view('message', 'File too large', ['text' => 'Go back and choose a smaller file.']);
        exit;
    }

    if (!hash_equals($_SESSION['csrf'] ?? '', input('csrf')) || input('csrf') === '') {
        http_response_code(419);
        view('message', 'Page expired', ['text' => 'Go back, reload the page and send the form again.']);
        exit;
    }
}

function current_page(): string
{
    return basename($_SERVER['SCRIPT_NAME']);
}
