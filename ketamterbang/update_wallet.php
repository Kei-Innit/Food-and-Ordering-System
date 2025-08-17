<?php
session_start();
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pgna = $_POST['id_pgna'] ?? null;
    $newBalance = $_POST['wallet_balance'] ?? null;

    if (!is_numeric($newBalance) || $newBalance < 0) {
        echo json_encode(["success" => false, "message" => "Invalid balance amount"]);
        exit;
    }

    // Update the wallet balance in the database using `id_pgna`
    $query = "UPDATE pengguna SET wallet_balance = ? WHERE id_pgna = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("di", $newBalance, $id_pgna);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Database update failed"]);
    }

    $stmt->close();
    $conn->close();
    exit;
}

echo json_encode(["success" => false, "message" => "Invalid request"]);
?>
