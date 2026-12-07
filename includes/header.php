<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h($page_title ?? "Blood Donation Management System") ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header><div class="container header-inner">
<a class="brand" href="index.php"><img src="assets/logo.jpg" alt="Logo"><span>Blood Donation Management</span></a>
<nav>
<a href="index.php">Home</a>
<a href="find-donor.php">Find Donor</a>
<a href="about.html">About</a>
<?php if (!empty($_SESSION["admin_id"])): ?>
<a href="dashboard.php">Dashboard</a><a href="add_donor.php">Add Donor</a><a href="view_donors.php">Donors</a><a href="add_request.php">Blood Request</a><a href="view_requests.php">Requests</a><a href="logout.php">Logout</a>
<?php else: ?>
<a href="login.php">Admin Login</a>
<?php endif; ?>
</nav></div></header>
<main class="container">
<?php if (!empty($_SESSION["flash_message"])): ?>
<div class="alert <?= h($_SESSION["flash_type"] ?? "success") ?>"><?= h($_SESSION["flash_message"]) ?></div>
<?php unset($_SESSION["flash_message"], $_SESSION["flash_type"]); endif; ?>
