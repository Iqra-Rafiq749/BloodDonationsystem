<?php
session_start();
$page_title="Home | Blood Donation Management System";
require "includes/config.php";
$donor_count=(int)$conn->query("SELECT COUNT(*) c FROM donors")->fetch_assoc()["c"];
$request_count=(int)$conn->query("SELECT COUNT(*) c FROM blood_requests WHERE status IN ('Pending','Approved')")->fetch_assoc()["c"];
require "includes/header.php";
?>
<section class="hero"><h1>Every Drop Counts</h1><p>Connect voluntary blood donors with people and hospitals in need.</p>
<a class="btn light" href="find-donor.php">Find a Donor</a>
<?php if(empty($_SESSION["admin_id"])): ?><a class="btn outline" href="login.php">Admin Login</a><?php else: ?><a class="btn outline" href="dashboard.php">Open Dashboard</a><?php endif; ?>
</section>
<div class="stats"><div class="stat"><strong><?= $donor_count ?></strong><span>Registered Donors</span></div><div class="stat"><strong><?= $request_count ?></strong><span>Active Blood Requests</span></div><div class="stat"><strong>8</strong><span>Blood Groups</span></div></div>
<section class="intro"><h2>Welcome to our Blood Donation Management System</h2><p>This system maintains donor records, helps search donors by blood group and city, and records hospital blood requests. Admin users can manage donor and request records through a secure dashboard.</p></section>
<?php require "includes/footer.php"; ?>
