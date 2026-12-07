<?php
require "includes/auth.php"; require_login();
require "includes/config.php";
$page_title="Admin Dashboard";
$donors=(int)$conn->query("SELECT COUNT(*) c FROM donors")->fetch_assoc()["c"];
$requests=(int)$conn->query("SELECT COUNT(*) c FROM blood_requests")->fetch_assoc()["c"];
$pending=(int)$conn->query("SELECT COUNT(*) c FROM blood_requests WHERE status='Pending'")->fetch_assoc()["c"];
require "includes/header.php";
?>
<h1>Admin Dashboard</h1><p>Welcome, <?= h($_SESSION["admin_username"]) ?>.</p>
<div class="stats"><div class="stat"><strong><?= $donors ?></strong><span>Total Donors</span></div><div class="stat"><strong><?= $requests ?></strong><span>Total Requests</span></div><div class="stat"><strong><?= $pending ?></strong><span>Pending Requests</span></div></div>
<div class="action-grid"><a class="action-card" href="add_donor.php">＋ Add New Donor</a><a class="action-card" href="view_donors.php">View / Manage Donors</a><a class="action-card" href="add_request.php">＋ Add Blood Request</a><a class="action-card" href="view_requests.php">View / Manage Requests</a></div>
<?php require "includes/footer.php"; ?>
