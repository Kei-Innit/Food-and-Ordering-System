<?php
session_start();
include 'db_connection.php';

// Ensure user is logged in
if (!isset($_SESSION['id_pgna'])) {
    echo json_encode(["success" => false, "message" => "Unauthorized access."]);
    exit();
}

$user_id = $_SESSION['id_pgna'];
$name = $_POST['nama_pgna'];
$phone = $_POST['no_tel'];
$password = $_POST['pwd'];

// Update query
$query = "UPDATE pengguna SET nama_pgna = ?, no_tel = ?, pwd = ? WHERE id_pgna = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("sssi", $name, $phone, $password, $user_id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "✅ Berjaya kemaskini butiran"]);
    $_SESSION['nama_pgna'] = $name; // Refresh session data
} else {
    echo json_encode(["success" => false, "message" => "❌ Gagal mengemaskini butiran"]);
}

$stmt->close();
$conn->close();
?>
