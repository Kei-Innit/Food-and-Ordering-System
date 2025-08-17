<?php
session_start(); //  Start session to track login state
include "db_connection.php"; //  Database connection

// Retrieve user input
$no_tel = $_POST['no_tel'];
$pwd = $_POST['pwd'];

// Check user validation in database
$sql = "SELECT * FROM pengguna WHERE no_tel = '$no_tel' AND pwd = '$pwd'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    //  User exists, fetch data
    $user = $result->fetch_assoc();
    
    //  Store user data in SESSION
    $_SESSION['id_pgna'] = $user['id_pgna'];
    $_SESSION['nama_pgna'] = $user['nama_pgna'];
    $_SESSION['no_tel'] = $user['no_tel'];
    $_SESSION['wallet_id'] = $user['wallet_id'];
    $_SESSION['jenis_pgna'] = $user['jenis_pgna'];
    $_SESSION['wallet_balance'] = $user['wallet_balance'];

    $message = "Log Masuk Berjaya!";
    $message_type = "success"; //  Redirect to home page
} else {
    $message = "Nombor telefon atau kata laluan salah!";
    $message_type = "error";
}

$conn->close();
echo json_encode(array("message" => $message, "message_type" => $message_type));
?>
