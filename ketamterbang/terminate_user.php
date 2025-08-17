<?php
session_start();
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pgna = $_POST['id_pgna'] ?? null;

    if (!$id_pgna) {
        echo json_encode(["success" => false, "message" => "Invalid user ID"]);
        exit;
    }

    // Delete user from database
    $query = "DELETE FROM pengguna WHERE id_pgna = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_pgna);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to delete user"]);
    }

    $stmt->close();
    $conn->close();
    exit;
}
?>
