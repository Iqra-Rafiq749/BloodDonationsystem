<?php
require "includes/auth.php"; require_login();
require "includes/config.php";
if ($_SERVER["REQUEST_METHOD"]!=="POST") { header("Location: add_donor.php"); exit; }
$action=$_POST["action"] ?? "add";
$id=(int)($_POST["donor_id"] ?? 0);
$name=trim($_POST["full_name"] ?? "");
$father=trim($_POST["father_name"] ?? "");
$gender=$_POST["gender"] ?? "";
$age=(int)($_POST["age"] ?? 0);
$group=$_POST["blood_group"] ?? "";
$phone=trim($_POST["phone"] ?? "");
$email=trim($_POST["email"] ?? "");
$city=trim($_POST["city"] ?? "");
$address=trim($_POST["address"] ?? "");
$last=$_POST["last_donation_date"] ?: null;
$available=isset($_POST["available"]) ? 1 : 0;
$groups=["A+","A-","B+","B-","AB+","AB-","O+","O-"];
if ($name==="" || !in_array($group,$groups,true) || $age<18 || $age>65 || $phone==="" || $city==="") {
    set_flash("Please complete all required fields correctly.","error");
    header("Location: ".($action==="edit" ? "edit_donor.php?id=".$id : "add_donor.php")); exit;
}
if ($email!=="" && !filter_var($email,FILTER_VALIDATE_EMAIL)) {
    set_flash("Please enter a valid email address.","error");
    header("Location: ".($action==="edit" ? "edit_donor.php?id=".$id : "add_donor.php")); exit;
}
if ($action==="edit") {
    $stmt=$conn->prepare("UPDATE donors SET full_name=?,father_name=?,gender=?,age=?,blood_group=?,phone=?,email=?,city=?,address=?,last_donation_date=?,available=? WHERE donor_id=?");
    $stmt->bind_param("sssissssssii",$name,$father,$gender,$age,$group,$phone,$email,$city,$address,$last,$available,$id);
    $stmt->execute(); set_flash("Donor record updated successfully.");
} else {
    $stmt=$conn->prepare("INSERT INTO donors(full_name,father_name,gender,age,blood_group,phone,email,city,address,last_donation_date,available) VALUES(?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("sssissssssi",$name,$father,$gender,$age,$group,$phone,$email,$city,$address,$last,$available);
    $stmt->execute(); set_flash("Donor registered successfully. Donor ID: ".$conn->insert_id);
}
header("Location: view_donors.php"); exit;
