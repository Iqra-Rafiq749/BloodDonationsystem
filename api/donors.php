<?php
require __DIR__ . "/_bootstrap.php";

$method = require_method(["GET", "POST", "PUT", "PATCH", "DELETE"]);
$conn = api_db();

if ($method === "GET") {
    $showAll = isset($_GET["all"]) && $_GET["all"] === "1";
    $bloodGroup = trim((string)($_GET["blood_group"] ?? ""));
    $city = trim((string)($_GET["city"] ?? ""));

    if ($showAll) {
        require_api_admin($conn);
        $sql = "SELECT donor_id, full_name, father_name, gender, age, blood_group, phone, email, city, address, last_donation_date, available, created_at FROM donors WHERE 1=1";
    } else {
        $sql = "SELECT donor_id, full_name, blood_group, city, phone, last_donation_date, available FROM donors WHERE available = 1";
    }

    $params = [];
    $types = "";
    if ($bloodGroup !== "" && in_array($bloodGroup, VALID_BLOOD_GROUPS, true)) {
        $sql .= " AND blood_group = ?";
        $params[] = $bloodGroup;
        $types .= "s";
    }
    if ($city !== "") {
        $sql .= " AND city LIKE ?";
        $params[] = "%" . $city . "%";
        $types .= "s";
    }

    $sql .= $showAll ? " ORDER BY donor_id DESC" : " ORDER BY full_name ASC";
    $stmt = $conn->prepare($sql);
    if ($params) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    foreach ($rows as &$r) {
        $r["donor_id"] = (int)$r["donor_id"];
        $r["available"] = (int)$r["available"];
        if (isset($r["age"])) {
            $r["age"] = (int)$r["age"];
        }
    }

    json_response(["donors" => $rows, "count" => count($rows)]);
}

require_api_admin($conn);

if ($method === "DELETE") {
    $body = read_json_body();
    $id = (int)($_GET["id"] ?? ($body["donor_id"] ?? 0));
    if ($id <= 0) {
        json_response(["error" => "Valid donor_id is required."], 422);
    }
    $stmt = $conn->prepare("DELETE FROM donors WHERE donor_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    if ($stmt->affected_rows === 0) {
        json_response(["error" => "Donor record not found."], 404);
    }
    json_response(["message" => "Donor deleted successfully.", "donor_id" => $id]);
}

$body = read_json_body();
$fullName = trim((string)($body["full_name"] ?? ""));
$fatherName = trim((string)($body["father_name"] ?? ""));
$gender = trim((string)($body["gender"] ?? "Male"));
$age = (int)($body["age"] ?? 0);
$bloodGroup = trim((string)($body["blood_group"] ?? ""));
$phone = trim((string)($body["phone"] ?? ""));
$email = trim((string)($body["email"] ?? ""));
$city = trim((string)($body["city"] ?? ""));
$address = trim((string)($body["address"] ?? ""));
$lastDonation = trim((string)($body["last_donation_date"] ?? ""));
$lastDonation = $lastDonation !== "" ? $lastDonation : null;
$available = isset($body["available"]) ? ((bool)$body["available"] ? 1 : 0) : 1;

if ($fullName === "" || !in_array($gender, VALID_GENDERS, true) || $age < 18 || $age > 65 || !in_array($bloodGroup, VALID_BLOOD_GROUPS, true) || $phone === "" || $city === "") {
    json_response(["error" => "Please complete all required donor fields (name, gender, age 18-65, valid blood group, phone, city)."], 422);
}
if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(["error" => "Please enter a valid email address."], 422);
}

if ($method === "POST") {
    $stmt = $conn->prepare("
        INSERT INTO donors (full_name, father_name, gender, age, blood_group, phone, email, city, address, last_donation_date, available)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("sssissssssi", $fullName, $fatherName, $gender, $age, $bloodGroup, $phone, $email, $city, $address, $lastDonation, $available);
    $stmt->execute();
    $newId = (int)$conn->insert_id;

    json_response([
        "message" => "Donor registered successfully.",
        "donor_id" => $newId
    ], 201);
}

// PUT or PATCH
$id = (int)($_GET["id"] ?? ($body["donor_id"] ?? 0));
if ($id <= 0) {
    json_response(["error" => "Valid donor_id is required for update."], 422);
}

$stmt = $conn->prepare("
    UPDATE donors
    SET full_name = ?, father_name = ?, gender = ?, age = ?, blood_group = ?, phone = ?, email = ?, city = ?, address = ?, last_donation_date = ?, available = ?
    WHERE donor_id = ?
");
$stmt->bind_param("sssissssssii", $fullName, $fatherName, $gender, $age, $bloodGroup, $phone, $email, $city, $address, $lastDonation, $available, $id);
$stmt->execute();

json_response([
    "message" => "Donor updated successfully.",
    "donor_id" => $id
]);
