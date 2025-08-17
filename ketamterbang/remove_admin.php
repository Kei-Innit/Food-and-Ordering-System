<?php
session_start();
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pgna = $_POST['id_pgna'] ?? null;

    if (!$id_pgna) {
        echo json_encode(["success" => false, "message" => "Invalid user ID"]);
        exit;
    }

    // Check if user is actually an admin
    $checkQuery = "SELECT jenis_pgna FROM pengguna WHERE id_pgna = ?";
    $stmtCheck = $conn->prepare($checkQuery);
    $stmtCheck->bind_param("i", $id_pgna);
    $stmtCheck->execute();
    $stmtCheck->bind_result($jenis_pgna);
    $stmtCheck->fetch();
    $stmtCheck->close();

    if ($jenis_pgna !== "admin") {
        echo json_encode(["success" => false, "message" => "User is not an Admin"]);
        exit;
    }

    // Update user to pelanggan
    $query = "UPDATE pengguna SET jenis_pgna = 'pelanggan' WHERE id_pgna = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_pgna);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to remove Admin role"]);
    }

    $stmt->close();
    $conn->close();
    exit;
}
?>
