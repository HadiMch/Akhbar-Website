<?php
require_once __DIR__ . '/constants.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $connection->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    error_log('Akhbar database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('The application database is temporarily unavailable.');
}
