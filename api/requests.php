<?php
require __DIR__ . "/_bootstrap.php";

$method = require_method(["GET", "POST", "PUT", "PATCH", "DELETE"]);
$conn = api_db();

if ($method === "GET") {
    $admin = current_api_admin($conn);
    $statusFilter = trim((string)($_GET["status"] ?? ""));

    if ($admin) {
        $sql = "SELECT request_id, hospital_name, contact_phone, city, blood_group, units, urgency, notes, status, created_at FROM blood_requests WHERE 1=1";
    } else {
        $sql = "SELECT request_id, hospital_name, city, blood_group, units, urgency, status, created_at FROM blood_requests WHERE 1=1";
    }

    $params = [];
    $types = "";
    if ($statusFilter !== "" && in_array($statusFilter, VALID_REQUEST_STATUSES, true)) {
        $sql .= " AND status = ?";
        $params[] = $statusFilter;
        $types .= "s";
    }
    $sql .= " ORDER BY request_id DESC LIMIT 100";

    $stmt = $conn->prepare($sql);
    if ($params) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    foreach ($rows as &$r) {
        $r["request_id"] = (int)$r["request_id"];
        $r["units"] = (int)$r["units"];
    }

    json_response(["requests" => $rows, "count" => count($rows)]);
}

if ($method === "POST") {
    $body = read_json_body();
    $hospital = trim((string)($body["hospital_name"] ?? ""));
    $phone = trim((string)($body["contact_phone"] ?? ""));
    $city = trim((string)($body["city"] ?? ""));
    $bloodGroup = trim((string)($body["blood_group"] ?? ""));
    $units = (int)($body["units"] ?? 0);
    $urgency = trim((string)($body["urgency"] ?? "Normal"));
    $notes = trim((string)($body["notes"] ?? ""));

    if ($hospital === "" || $phone === "" || $city === "" || !in_array($bloodGroup, VALID_BLOOD_GROUPS, true) || $units < 1 || $units > 100 || !in_array($urgency, VALID_URGENCIES, true)) {
        json_response(["error" => "Please complete all required blood request fields (hospital, phone, city, blood group, units 1-100, urgency)."], 422);
    }

    $stmt = $conn->prepare("
        INSERT INTO blood_requests (hospital_name, contact_phone, city, blood_group, units, urgency, notes)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("ssssiss", $hospital, $phone, $city, $bloodGroup, $units, $urgency, $notes);
    $stmt->execute();

    json_response([
        "message" => "Blood request submitted successfully.",
        "request_id" => (int)$conn->insert_id,
        "status" => "Pending"
    ], 201);
}

require_api_admin($conn);

if ($method === "DELETE") {
    $body = read_json_body();
    $id = (int)($_GET["id"] ?? ($body["request_id"] ?? 0));
    if ($id <= 0) {
        json_response(["error" => "Valid request_id is required."], 422);
    }
    $stmt = $conn->prepare("DELETE FROM blood_requests WHERE request_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    if ($stmt->affected_rows === 0) {
        json_response(["error" => "Blood request not found."], 404);
    }
    json_response(["message" => "Blood request deleted.", "request_id" => $id]);
}

// PUT or PATCH: update status
$body = read_json_body();
$id = (int)($_GET["id"] ?? ($body["request_id"] ?? 0));
$status = trim((string)($body["status"] ?? ""));

if ($id <= 0 || !in_array($status, VALID_REQUEST_STATUSES, true)) {
    json_response(["error" => "Valid request_id and status (Pending, Approved, Fulfilled, Rejected) are required."], 422);
}

$stmt = $conn->prepare("UPDATE blood_requests SET status = ? WHERE request_id = ?");
$stmt->bind_param("si", $status, $id);
$stmt->execute();

if ($stmt->affected_rows === 0) {
    $check = $conn->prepare("SELECT request_id FROM blood_requests WHERE request_id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    if (!$check->get_result()->fetch_assoc()) {
        json_response(["error" => "Blood request not found."], 404);
    }
}

json_response([
    "message" => "Request status updated.",
    "request_id" => $id,
    "status" => $status
]);
