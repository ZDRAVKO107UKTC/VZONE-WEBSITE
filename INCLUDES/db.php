<?php
require_once __DIR__ . "/functions.php";

$host = getenv("DB_HOST") ?: "localhost";
$db = getenv("DB_NAME") ?: "vzone";
$user = getenv("DB_USER") ?: "root";
$pass = getenv("DB_PASS") ?: "";
$port = (int)(getenv("DB_PORT") ?: 3306);

try {
    $conn = new mysqli($host, $user, $pass, $db, $port);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    error_log("Database connection failed: " . $e->getMessage());
    http_response_code(500);
    exit("Няма връзка с базата данни.");
}
?>