<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('ROOT_URL', getenv('AKHBAR_ROOT_URL') ?: 'http://localhost/akhbar/src/phpp/');

define('DB_HOST', getenv('AKHBAR_DB_HOST') ?: 'localhost');
define('DB_USER', getenv('AKHBAR_DB_USER') ?: 'root');
define('DB_PASS', getenv('AKHBAR_DB_PASSWORD') ?: '');
define('DB_NAME', getenv('AKHBAR_DB_NAME') ?: 'akhbar');
