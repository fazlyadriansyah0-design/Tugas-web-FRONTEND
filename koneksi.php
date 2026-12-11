<?php
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_tugas';

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset('utf8mb4');
