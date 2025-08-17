<?php
session_start(); // ✅ Start session to track registration state
include "db_connection.php"; // ✅ Use shared database connection

// Retrieve form data
$nama_pgna = $_POST['nama_pgna'];
$no_tel = $_POST['no_tel'];
$pwd = $_POST['pwd']; 
$jenis_pgna = "pelanggan"; // Default account type

// Step 1: Insert user data WITHOUT wallet_id
$sql = "INSERT INTO pengguna (nama_pgna, pwd, no_tel, jenis_pgna) VALUES ('$nama_pgna', '$pwd', '$no_tel', '$jenis_pgna')";

if ($conn->query($sql) === TRUE) {
    // Step 2: Get the last inserted id_pgna
    $id_pgna = $conn->insert_id;

    // Step 3: Generate wallet_id as "W_{id_pgna}"
    $wallet_id = "W_" . $id_pgna;

    // Step 4: Update the user record with the correct wallet_id
    $update_sql = "UPDATE pengguna SET wallet_id='$wallet_id' WHERE id_pgna=$id_pgna";
    $conn->query($update_sql);

    // Step 5: Fetch the new user data and store in SESSION
    $result = $conn->query("SELECT * FROM pengguna WHERE id_pgna = $id_pgna");
    if ($result && $user = $result->fetch_assoc()) {
        $_SESSION['id_pgna'] = $user['id_pgna'];
        $_SESSION['nama_pgna'] = $user['nama_pgna'];
        $_SESSION['no_tel'] = $user['no_tel'];
        $_SESSION['wallet_id'] = $user['wallet_id'];
        $_SESSION['jenis_pgna'] = $user['jenis_pgna'];
        $_SESSION['wallet_balance'] = $user['wallet_balance'];
    }

    $message = "Pendaftaran berjaya!";
    $message_type = "success";
} else {
    $message = "Pendaftaran gagal. Sila cuba lagi.";
    $message_type = "error";
}

$conn->close();
echo json_encode(array("message" => $message, "message_type" => $message_type));
?>
