<?php
require __DIR__ . "/_bootstrap.php";

json_response([
    "service" => "Blood Donation Management System Backend API",
    "version" => "1.0.0",
    "endpoints" => [
        "GET /api/health.php" => "Service & database health check",
        "GET /api/stats.php" => "Dashboard & blood group statistics",
        "GET /api/donors.php" => "Search available donors (or ?all=1 with admin Bearer token)",
        "POST /api/donors.php" => "Create donor (admin Bearer token required)",
        "PUT /api/donors.php" => "Update donor (admin Bearer token required)",
        "DELETE /api/donors.php?id={id}" => "Delete donor (admin Bearer token required)",
        "GET /api/requests.php" => "List blood requests",
        "POST /api/requests.php" => "Submit a new blood request",
        "PUT /api/requests.php" => "Update request status (admin Bearer token required)",
        "DELETE /api/requests.php?id={id}" => "Delete blood request (admin Bearer token required)",
        "POST /api/contact.php" => "Submit contact / feedback message",
        "GET /api/contact.php" => "List contact messages (admin Bearer token required)",
        "GET|POST /api/setup_admin.php" => "Check or initialize first admin account",
        "POST|GET|DELETE /api/auth.php" => "Admin login, token verify, logout"
    ]
]);
