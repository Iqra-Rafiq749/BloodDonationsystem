<?php
require __DIR__ . "/_bootstrap.php";

require_method(["GET"]);

try {
    $conn = api_db();
    $donors = (int)$conn->query("SELECT COUNT(*) AS c FROM donors")->fetch_assoc()["c"];
    $availableDonors = (int)$conn->query("SELECT COUNT(*) AS c FROM donors WHERE available = 1")->fetch_assoc()["c"];
    $activeRequests = (int)$conn->query("SELECT COUNT(*) AS c FROM blood_requests WHERE status IN ('Pending','Approved')")->fetch_assoc()["c"];

    json_response([
        "status" => "online",
        "service" => "Blood Donation Management System - Backend API",
        "version" => "1.0.0",
        "database" => [
            "driver" => "mysql",
            "connected" => true
        ],
        "counts" => [
            "donors" => $donors,
            "available_donors" => $availableDonors,
            "active_requests" => $activeRequests
        ],
        "endpoints" => [
            "GET /api/health.php" => "Service & database health check",
            "GET /api/stats.php" => "Dashboard & blood group statistics",
            "GET|POST|PUT|DELETE /api/donors.php" => "Donor search & admin CRUD",
            "GET|POST|PUT|DELETE /api/requests.php" => "Hospital blood requests & status management",
            "POST|GET /api/contact.php" => "Contact & feedback submissions",
            "GET|POST /api/setup_admin.php" => "First-time admin setup",
            "POST|GET|DELETE /api/auth.php" => "Admin authentication"
        ],
        "timestamp" => gmdate("c")
    ]);
} catch (Throwable $e) {
    json_response([
        "status" => "error",
        "database" => [
            "driver" => "mysql",
            "connected" => false
        ],
        "details" => $e->getMessage(),
        "timestamp" => gmdate("c")
    ], 503);
}
