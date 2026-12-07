<?php
session_start();
require "includes/config.php";
require "includes/auth.php";
if (!empty($_SESSION["admin_id"])) { header("Location: dashboard.php"); exit; }
$page_title="Admin Login";
if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $username=trim($_POST["username"] ?? "");
    $password=$_POST["password"] ?? "";
    $stmt=$conn->prepare("SELECT admin_id, username, password_hash FROM admins WHERE username=?");
    $stmt->bind_param("s",$username); $stmt->execute();
    $admin=$stmt->get_result()->fetch_assoc();
    if ($admin && password_verify($password,$admin["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["admin_id"]=$admin["admin_id"];
        $_SESSION["admin_username"]=$admin["username"];
        header("Location: dashboard.php"); exit;
    }
    $error="Invalid username or password.";
}
require "includes/header.php";
?>
<h1>Admin Login</h1>
<?php if(isset($_GET["status"]) && $_GET["status"]==="login_required"): ?><div class="alert error">Please log in to continue.</div><?php endif; ?>
<?php if(!empty($error)): ?><div class="alert error"><?= h($error) ?></div><?php endif; ?>
<form method="post" class="form-card">
<label>Username<input name="username" required autocomplete="username"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label>
<button class="btn" type="submit">Login</button>
</form>
<p class="muted">First time? Run <code>setup_admin.php</code> once to create your admin account, then delete that setup file.</p>
<?php require "includes/footer.php"; ?>
