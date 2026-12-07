<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function require_login(): void {
    if (empty($_SESSION["admin_id"])) {
        header("Location: login.php?status=login_required");
        exit;
    }
}
function h($value): string {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}
function set_flash(string $message, string $type="success"): void {
    $_SESSION["flash_message"] = $message;
    $_SESSION["flash_type"] = $type;
}
