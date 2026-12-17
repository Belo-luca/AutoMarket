<?php
$envFile = __DIR__ . '/../.env.automarket';
$env = file_exists($envFile) ? parse_ini_file($envFile, false, INI_SCANNER_TYPED) : [];

$host = $env['DB_HOST'] ?? getenv('DB_HOST');
$port = $env['DB_PORT'] ?? getenv('DB_PORT');
$db   = $env['DB_NAME'] ?? getenv('DB_NAME');
$user = $env['DB_USER'] ?? getenv('DB_USER');
$pass = $env['DB_PASS'] ?? getenv('DB_PASS');

if (!$host || !$user || !$db) {
    error_log('Errore: file .env mancante o incompleto.');
    http_response_code(500);
    exit('Servizio temporaneamente non disponibile.');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $link = mysqli_init();
    mysqli_options($link, MYSQLI_OPT_CONNECT_TIMEOUT, 5);
    mysqli_real_connect($link, $host, $user, $pass, $db, (int) $port);
    mysqli_set_charset($link, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('Errore connessione Filess.io: ' . $e->getMessage());
    http_response_code(500);
    exit('Servizio temporaneamente non disponibile.');
}
