<?php
session_start();
include 'db_connection.php'; // Ensure this file properly connects to your database

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pgna = trim($_POST['nama_pgna']);
    $no_tel = trim($_POST['no_tel']);
    $pwd = $_POST['pwd'];
    $jenis_pgna = $_POST['jenis_pgna'] ?? null; // ✅ Ensure this value is received

    error_log("Received: Name=$nama_pgna, Phone=$no_tel, Password=$pwd, Role=$jenis_pgna");

    // Validate inputs
    if (empty($nama_pgna) || empty($no_tel) || empty($pwd) || empty($jenis_pgna)) {
        header("Location: register_user_adm.php?status=error&message=Sila lengkapkan semua informasi.");
        exit;
    }

    // Check if phone number already exists
    $checkQuery = "SELECT id_pgna FROM pengguna WHERE no_tel = ?";
    $stmtCheck = $conn->prepare($checkQuery);
    $stmtCheck->bind_param("s", $no_tel);
    $stmtCheck->execute();
    $stmtCheck->store_result();

    if ($stmtCheck->num_rows > 0) {
        $stmtCheck->close();
        header("Location: register_user_adm.php?status=error&message=Nombor telefon sudah wujud.");
        exit;
    }
    $stmtCheck->close();

    $plainPwd = $pwd; // Store as plain text

    // Insert user first WITHOUT wallet_id
    $query = "INSERT INTO pengguna (nama_pgna, no_tel, pwd, jenis_pgna, wallet_balance) 
    VALUES (?, ?, ?, ?, 0.00)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssss", $nama_pgna, $no_tel, $plainPwd, $jenis_pgna);

    if ($stmt->execute()) {
    // Get the inserted id_pgna
    $new_id_pgna = $stmt->insert_id;

    // Generate wallet_id based on the new id_pgna
    $wallet_id = "W_" . $new_id_pgna;

    // Update the user's wallet_id
    $updateQuery = "UPDATE pengguna SET wallet_id = ? WHERE id_pgna = ?";
    $stmtUpdate = $conn->prepare($updateQuery);
    $stmtUpdate->bind_param("si", $wallet_id, $new_id_pgna);
    $stmtUpdate->execute();
    $stmtUpdate->close();

    header("Location: register_user_adm.php?status=success&message=Pengguna telah berjaya didaftarkan.");
    } else {
    header("Location: register_user_adm.php?status=error&message=Gagal mendaftar pengguna.");
    }

    $stmt->close();
    $conn->close();
    exit;
}
?>
