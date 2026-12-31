<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

// Details go to the log. The visitor only sees a generic page.
ini_set('display_errors', '0');
ini_set('log_errors', '1');
set_exception_handler(function (Throwable $error): void {
    error_log((string) $error);
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    http_response_code(500);
    require __DIR__ . '/views/error-500.php';
});

// The site has no JavaScript, so the browser runs none, even if someone manages to write it in a page.
// No other site can show these pages inside its own, to make people click without knowing it.
header("Content-Security-Policy: default-src 'self'; script-src 'none'; object-src 'none'; base-uri 'none'; "
    . "form-action 'self'; frame-ancestors 'none'; "
    . "style-src 'self' https://fonts.googleapis.com; font-src https://fonts.gstatic.com");
header('X-Content-Type-Options: nosniff');
header_remove('X-Powered-By');

session_start([
    // Its own name, so it is never mixed with other projects of the same server.
    'name' => 'job_finder',
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => ($_SERVER['HTTPS'] ?? 'off') !== 'off',
    'use_strict_mode' => true,
]);

check_access();

if (is_post()) {
    verify_csrf();
}
