<?php
declare(strict_types=1);

const ROOT_PATH = __DIR__ . '/../..';
function env_value(string $key, ?string $default = null): ?string {
    static $values = null;
    if ($values === null) {
        $values = [];
        $file = ROOT_PATH . '/.env';
        if (is_file($file)) foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
            [$k, $v] = explode('=', $line, 2); $values[trim($k)] = trim($v, " \t\"'");
        }
    }
    return $_ENV[$key] ?? $values[$key] ?? $default;
}
return [
    'name' => env_value('APP_NAME', 'Smart E-Waste Management'),
    'url' => rtrim(env_value('APP_URL', 'http://localhost/EWMS/public'), '/'),
    'timeout' => (int) env_value('SESSION_TIMEOUT', '1800'),
    'db' => ['host'=>env_value('DB_HOST','127.0.0.1'),'port'=>env_value('DB_PORT','3306'),'name'=>env_value('DB_NAME','ewms'),'user'=>env_value('DB_USER','root'),'pass'=>env_value('DB_PASS','')],
];
