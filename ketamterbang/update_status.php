<?php
session_start();
include_once 'db_connection.php';

header("Content-Type: application/json");

if (!isset($_SESSION['id_pgna']) || $_SESSION['jenis_pgna'] !== "admin") {
    echo json_encode(["success" => false, "error" => "Unauthorized access"]);
    exit();
}

if (!isset($_POST['id_pesan']) || !isset($_POST['status'])) {
    echo json_encode(["success" => false, "error" => "Missing parameters"]);
    exit();
}

$id_pesan = intval($_POST['id_pesan']);
$status = $_POST['status'];

if (!in_array($status, ["complete", "cancelled"])) {
    echo json_encode(["success" => false, "error" => "Invalid status"]);
    exit();
}

$sql = "UPDATE rujukan_pesanan SET status = ? WHERE id_pesan = ? AND status = 'pending'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $status, $id_pesan);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => "Status pesanan gagal dikemaskini"]);
}

$stmt->close();
$conn->close();
?>
