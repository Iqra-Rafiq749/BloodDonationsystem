<?php
require "includes/auth.php"; require_login(); require "includes/config.php";
if($_SERVER["REQUEST_METHOD"]!=="POST"){header("Location: add_request.php");exit;}
$hospital=trim($_POST["hospital_name"]??""); $phone=trim($_POST["contact_phone"]??""); $city=trim($_POST["city"]??"");
$group=$_POST["blood_group"]??""; $units=(int)($_POST["units"]??0); $urgency=$_POST["urgency"]??"Normal"; $notes=trim($_POST["notes"]??"");
$groups=["A+","A-","B+","B-","AB+","AB-","O+","O-"];
if($hospital===""||$phone===""||$city===""||!in_array($group,$groups,true)||$units<1||!in_array($urgency,["Normal","Urgent","Critical"],true)){
 set_flash("Please complete all required request fields.","error");header("Location: add_request.php");exit;
}
$stmt=$conn->prepare("INSERT INTO blood_requests(hospital_name,contact_phone,city,blood_group,units,urgency,notes) VALUES(?,?,?,?,?,?,?)");
$stmt->bind_param("ssssiss",$hospital,$phone,$city,$group,$units,$urgency,$notes);$stmt->execute();
set_flash("Blood request saved successfully. Request ID: ".$conn->insert_id);header("Location: view_requests.php");exit;
