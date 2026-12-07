<?php
require __DIR__ . "/_bootstrap.php";

$method = require_method(["GET", "POST", "DELETE"]);
$conn = api_db();

if ($method === "GET") {
    $admin = require_api_admin($conn);
    json_response([
        "authenticated" => true,
        "admin" => $admin
    ]);
}

if ($method === "DELETE") {
    $token = get_bearer_token();
    if ($token !== null) {
        $hash = hash("sha256", $token);
        $stmt = $conn->prepare("DELETE FROM admin_tokens WHERE token_hash = ?");
        $stmt->bind_param("s", $hash);
        $stmt->execute();
    }
    json_response(["message" => "Logged out successfully."]);
}

$body = read_json_body();
$username = trim((string)($body["username"] ?? ""));
$password = (string)($body["password"] ?? "");

if ($username === "" || $password === "") {
    json_response(["error" => "Username and password are required."], 422);
}

$stmt = $conn->prepare("SELECT admin_id, username, password_hash FROM admins WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();

if (!$admin || !password_verify($password, $admin["password_hash"])) {
    json_response(["error" => "Invalid username or password."], 401);
}

$conn->query("DELETE FROM admin_tokens WHERE expires_at <= NOW()");

$rawToken = bin2hex(random_bytes(32));
$tokenHash = hash("sha256", $rawToken);
$expiresAt = gmdate("Y-m-d H:i:s", time() + 86400);
$adminId = (int)$admin["admin_id"];

$ins = $conn->prepare("INSERT INTO admin_tokens (admin_id, token_hash, expires_at) VALUES (?, ?, ?)");
$ins->bind_param("iss", $adminId, $tokenHash, $expiresAt);
$ins->execute();

json_response([
    "token" => $rawToken,
    "expires_at" => $expiresAt,
    "admin" => [
        "admin_id" => $adminId,
        "username" => $admin["username"]
    ]
]);
