<?php
require __DIR__ . "/_bootstrap.php";

$method = require_method(["GET", "POST"]);
$conn = api_db();

$count = (int)$conn->query("SELECT COUNT(*) AS c FROM admins")->fetch_assoc()["c"];

if ($method === "GET") {
    json_response(["has_admin" => $count > 0]);
}

if ($count > 0) {
    json_response(["error" => "An admin account already exists. Please sign in instead."], 403);
}

$body = read_json_body();
$username = trim((string)($body["username"] ?? ""));
$password = (string)($body["password"] ?? "");

if ($username === "" || strlen($username) > 60) {
    json_response(["error" => "Please enter a valid username (1-60 characters)."], 422);
}
if (strlen($password) < 8) {
    json_response(["error" => "Password must be at least 8 characters long."], 422);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO admins (username, password_hash) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hash);
$stmt->execute();

json_response([
    "message" => "First admin account created successfully. You can now log in.",
    "admin" => [
        "admin_id" => (int)$conn->insert_id,
        "username" => $username
    ]
], 201);
