<?php
declare(strict_types=1);

define("API_MODE", true);

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if (($_SERVER["REQUEST_METHOD"] ?? "GET") === "OPTIONS") {
    http_response_code(204);
    exit;
}

const VALID_BLOOD_GROUPS = ["A+", "A-", "B+", "B-", "AB+", "AB-", "O+", "O-"];
const VALID_GENDERS = ["Male", "Female", "Other"];
const VALID_URGENCIES = ["Normal", "Urgent", "Critical"];
const VALID_REQUEST_STATUSES = ["Pending", "Approved", "Fulfilled", "Rejected"];

function json_response(array $payload, int $status = 200): void {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function read_json_body(): array {
    $raw = file_get_contents("php://input");
    if ($raw !== false && trim($raw) !== "") {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return $decoded;
        }
        json_response(["error" => "Invalid JSON request body."], 400);
    }
    return $_POST ?: [];
}

function api_db(): mysqli {
    static $cached = null;
    if ($cached instanceof mysqli) {
        return $cached;
    }

    try {
        require __DIR__ . "/../includes/config.php";
        /** @var mysqli $conn */
        ensure_runtime_tables($conn);
        $cached = $conn;
        return $cached;
    } catch (Throwable $e) {
        json_response([
            "error" => "Database connection failed.",
            "details" => $e->getMessage()
        ], 503);
    }
}

function ensure_runtime_tables(mysqli $conn): void {
    $conn->query("
        CREATE TABLE IF NOT EXISTS admin_tokens (
          token_id INT AUTO_INCREMENT PRIMARY KEY,
          admin_id INT NOT NULL,
          token_hash CHAR(64) NOT NULL UNIQUE,
          expires_at DATETIME NOT NULL,
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          CONSTRAINT fk_admin_token_admin FOREIGN KEY (admin_id) REFERENCES admins(admin_id) ON DELETE CASCADE,
          INDEX idx_token_expires (expires_at)
        )
    ");
    $conn->query("
        CREATE TABLE IF NOT EXISTS contact_messages (
          message_id INT AUTO_INCREMENT PRIMARY KEY,
          full_name VARCHAR(120) NOT NULL,
          email VARCHAR(120) NOT NULL,
          age TINYINT UNSIGNED DEFAULT NULL,
          phone VARCHAR(30) DEFAULT NULL,
          education VARCHAR(120) DEFAULT NULL,
          profession VARCHAR(120) DEFAULT NULL,
          hear_about VARCHAR(60) DEFAULT NULL,
          visit_again ENUM('Yes','No') DEFAULT NULL,
          comment TEXT DEFAULT NULL,
          email_updates TINYINT(1) NOT NULL DEFAULT 0,
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
}

function get_bearer_token(): ?string {
    $header = $_SERVER["HTTP_AUTHORIZATION"]
        ?? $_SERVER["REDIRECT_HTTP_AUTHORIZATION"]
        ?? "";

    if ($header === "" && function_exists("apache_request_headers")) {
        $headers = apache_request_headers();
        foreach ($headers as $key => $val) {
            if (strcasecmp((string)$key, "Authorization") === 0) {
                $header = (string)$val;
                break;
            }
        }
    }

    if (preg_match('/Bearer\s+([A-Fa-f0-9]{32,128})/i', $header, $m)) {
        return $m[1];
    }
    return null;
}

function current_api_admin(mysqli $conn): ?array {
    $token = get_bearer_token();
    if ($token !== null) {
        $hash = hash("sha256", $token);
        $stmt = $conn->prepare("
            SELECT a.admin_id, a.username
            FROM admin_tokens t
            INNER JOIN admins a ON a.admin_id = t.admin_id
            WHERE t.token_hash = ? AND t.expires_at > NOW()
            LIMIT 1
        ");
        $stmt->bind_param("s", $hash);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        if ($row) {
            return $row;
        }
    }

    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
        @session_start();
    }
    if (!empty($_SESSION["admin_id"])) {
        return [
            "admin_id" => (int)$_SESSION["admin_id"],
            "username" => (string)($_SESSION["admin_username"] ?? "admin")
        ];
    }
    return null;
}

function require_api_admin(mysqli $conn): array {
    $admin = current_api_admin($conn);
    if (!$admin) {
        json_response(["error" => "Authentication required. Provide a valid Bearer token."], 401);
    }
    return $admin;
}

function require_method(array $allowed): string {
    $method = strtoupper($_SERVER["REQUEST_METHOD"] ?? "GET");
    if (!in_array($method, $allowed, true)) {
        json_response([
            "error" => "Method not allowed.",
            "allowed" => $allowed
        ], 405);
    }
    return $method;
}
