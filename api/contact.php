<?php
require __DIR__ . "/_bootstrap.php";

$method = require_method(["GET", "POST"]);
$conn = api_db();

if ($method === "GET") {
    require_api_admin($conn);
    $rows = $conn->query("
        SELECT message_id, full_name, email, age, phone, education, profession, hear_about, visit_again, comment, email_updates, created_at
        FROM contact_messages
        ORDER BY message_id DESC
        LIMIT 100
    ")->fetch_all(MYSQLI_ASSOC);

    json_response(["messages" => $rows, "count" => count($rows)]);
}

$body = read_json_body();
$fullName = trim((string)($body["name"] ?? $body["full_name"] ?? ""));
$email = trim((string)($body["email"] ?? ""));
$ageRaw = $body["age"] ?? null;
$age = ($ageRaw !== null && $ageRaw !== "") ? (int)$ageRaw : null;
$phone = trim((string)($body["contact_no"] ?? $body["phone"] ?? ""));
$education = trim((string)($body["education"] ?? ""));
$profession = trim((string)($body["profession"] ?? ""));
$hearAbout = trim((string)($body["hear_about"] ?? ""));
$visitAgain = trim((string)($body["visit_again"] ?? ""));
$visitAgain = in_array($visitAgain, ["Yes", "No"], true) ? $visitAgain : null;
$comment = trim((string)($body["comment"] ?? ""));
$emailUpdates = !empty($body["signup"]) || !empty($body["email_updates"]) ? 1 : 0;

if ($fullName === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(["error" => "Please provide a valid full name and email address."], 422);
}

$stmt = $conn->prepare("
    INSERT INTO contact_messages (full_name, email, age, phone, education, profession, hear_about, visit_again, comment, email_updates)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("ssissssssi", $fullName, $email, $age, $phone, $education, $profession, $hearAbout, $visitAgain, $comment, $emailUpdates);
$stmt->execute();

json_response([
    "message" => "Thank you! Your feedback has been submitted.",
    "message_id" => (int)$conn->insert_id
], 201);
