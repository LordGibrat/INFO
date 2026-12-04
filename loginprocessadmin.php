<?php
session_start();
$adminId = getenv('INFO_ADMIN_ID');
$adminPassword = getenv('INFO_ADMIN_PASSWORD');
$id = (string) ($_POST['admin_id'] ?? '');
$password = (string) ($_POST['password'] ?? '');

if ($adminId && $adminPassword && hash_equals($adminId, $id) && hash_equals($adminPassword, $password)) {
    session_regenerate_id(true);
    $_SESSION['admin_logged_in'] = true;
    header("Location: adminpage.php");
} else {
    $_SESSION['error'] = "Invalid ID or password.";
    header("Location: adminlogin.php");
}
exit;
?>
