<?php
include 'db_connection.php';

if (!isset($_GET['id'])) {
    echo json_encode(["success" => false, "message" => "❌ ID menu tidak sah."]);
    exit();
}

$menu_id = intval($_GET['id']); // ✅ Ensure it's a valid integer

// ✅ Delete menu from database
$query = "DELETE FROM menu WHERE id_menu = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $menu_id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "✅ Menu berjaya dipadam."]);
} else {
    echo json_encode(["success" => false, "message" => "❌ Menu gagal dipadam."]);
}

$stmt->close();
$conn->close();
?>
