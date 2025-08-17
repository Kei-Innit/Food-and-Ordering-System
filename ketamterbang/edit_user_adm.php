<?php
session_start();
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pgna = $_POST['id_pgna'] ?? null;
    $nama_pgna = $_POST['nama_pgna'] ?? null;
    $pwd = $_POST['pwd'] ?? null;
    $no_tel = $_POST['no_tel'] ?? null;

    if (!$id_pgna || !$nama_pgna || !$pwd || !$no_tel) {
        echo json_encode(["success" => false, "message" => "All fields are required"]);
        exit;
    }

    // Update user details
    $query = "UPDATE pengguna SET nama_pgna = ?, pwd = ?, no_tel = ? WHERE id_pgna = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssi", $nama_pgna, $pwd, $no_tel, $id_pgna);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Database update failed"]);
    }

    $stmt->close();
    $conn->close();
    exit;
}
?>
