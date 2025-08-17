<?php
session_start();
include "db_connection.php"; // ✅ Use shared database connection

// ✅ Define restricted pages (only logged-in users can access)
$restricted_pages = [
    "order.php", "menufood.php",
    "wallet.php", 
    "cart.php", "placeorder.php", 
    "settings.php", "history.php", "accmanage.php", "addmenu.html"];

// ✅ Get the current page name
$current_page = basename($_SERVER['PHP_SELF']);
// 🛡️ Check if user is logged in AND is on a protected page
if (in_array($current_page, $restricted_pages)) {
    // ✅ If user is NOT logged in and tries to access a restricted page, redirect to login
    if (!isset($_SESSION['id_pgna'])) {
        header("Location: login.html");
        exit();
    }

    // Check if user exists in database
    $id_pgna = $_SESSION['id_pgna'];
    $check_sql = "SELECT id_pgna FROM pengguna WHERE id_pgna = $id_pgna";
    $result = $conn->query($check_sql);

    // User no longer exists ➜ Destroy session and redirect
    if (!$result || $result->num_rows === 0) {
        session_unset();
        session_destroy();
        header("Location: login.html");
        exit();
    }
}

// ✅ Ensure user role is always set
if (!isset($_SESSION['jenis_pgna'])) {
    $_SESSION['jenis_pgna'] = "guest"; // Default to guest (non-logged-in user)
}
?>
