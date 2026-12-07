<?php
$DBServer = getenv("DB_HOST") ?: "localhost";
$DBPort   = (int)(getenv("DB_PORT") ?: 3306);
$DBUser   = getenv("DB_USER") ?: "root";
$DBPass   = getenv("DB_PASS") !== false ? getenv("DB_PASS") : "";
$DBName   = getenv("DB_NAME") ?: "blood_donation_db";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($DBServer, $DBUser, $DBPass, $DBName, $DBPort);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    if (defined("API_MODE") && API_MODE === true) {
        throw $e;
    }
    die("Database connection failed. Check includes/config.php (or DB_* env vars) and import database.sql. Details: " . htmlspecialchars($e->getMessage()));
}
