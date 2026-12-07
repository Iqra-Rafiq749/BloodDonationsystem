<?php
require "includes/config.php";
$message="";
if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $username=trim($_POST["username"] ?? "");
    $password=$_POST["password"] ?? "";
    if ($username==="" || strlen($password)<8) $message="Enter a username and a password of at least 8 characters.";
    else {
        $hash=password_hash($password,PASSWORD_DEFAULT);
        try {
            $stmt=$conn->prepare("INSERT INTO admins(username,password_hash) VALUES(?,?)");
            $stmt->bind_param("ss",$username,$hash); $stmt->execute();
            $message="Admin created. Delete setup_admin.php now, then sign in from login.php.";
        } catch (mysqli_sql_exception $e) { $message="Could not create account. Username may already exist."; }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Create Admin</title><link rel="stylesheet" href="style.css"></head><body><main class="container"><h1>Create First Admin</h1><p class="alert"><?= htmlspecialchars($message) ?></p><form method="post" class="form-card"><label>Username<input name="username" required></label><label>Password (minimum 8 characters)<input type="password" name="password" minlength="8" required></label><button class="btn">Create Admin</button></form></main></body></html>
