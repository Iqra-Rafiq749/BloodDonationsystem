<?php
require __DIR__ . "/_bootstrap.php";

require_method(["GET"]);
$conn = api_db();

$totalDonors = (int)$conn->query("SELECT COUNT(*) AS c FROM donors")->fetch_assoc()["c"];
$availableDonors = (int)$conn->query("SELECT COUNT(*) AS c FROM donors WHERE available = 1")->fetch_assoc()["c"];
$totalRequests = (int)$conn->query("SELECT COUNT(*) AS c FROM blood_requests")->fetch_assoc()["c"];
$pendingRequests = (int)$conn->query("SELECT COUNT(*) AS c FROM blood_requests WHERE status = 'Pending'")->fetch_assoc()["c"];
$activeRequests = (int)$conn->query("SELECT COUNT(*) AS c FROM blood_requests WHERE status IN ('Pending','Approved')")->fetch_assoc()["c"];

$groupCounts = array_fill_keys(VALID_BLOOD_GROUPS, 0);
$res = $conn->query("SELECT blood_group, COUNT(*) AS c FROM donors WHERE available = 1 GROUP BY blood_group");
while ($row = $res->fetch_assoc()) {
    $bg = $row["blood_group"];
    if (isset($groupCounts[$bg])) {
        $groupCounts[$bg] = (int)$row["c"];
    }
}

json_response([
    "total_donors" => $totalDonors,
    "available_donors" => $availableDonors,
    "total_requests" => $totalRequests,
    "pending_requests" => $pendingRequests,
    "active_requests" => $activeRequests,
    "blood_groups" => $groupCounts
]);
