<?php
require "includes/auth.php"; require_login(); require "includes/config.php";
$id=(int)($_GET["id"] ?? 0);
$stmt=$conn->prepare("DELETE FROM donors WHERE donor_id=?"); $stmt->bind_param("i",$id); $stmt->execute();
set_flash($stmt->affected_rows ? "Donor record deleted." : "Donor record not found.", $stmt->affected_rows ? "success":"error");
header("Location: view_donors.php"); exit;
