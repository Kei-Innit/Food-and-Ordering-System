<?php
include 'db_connection.php';

if (!isset($_GET['id'])) {
    echo json_encode(["error" => "No menu ID provided"]);
    exit();
}

$menu_id = intval($_GET['id']); // ✅ Ensure it's a valid integer

$query = "SELECT id_menu, nama_menu, harga, desc_menu, imej_url, id_cat FROM menu WHERE id_menu = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $menu_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $menu_item = $result->fetch_assoc();
    echo json_encode($menu_item); // ✅ Return data as JSON
} else {
    echo json_encode(["error" => "Menu item not found"]);
}

$stmt->close();
$conn->close();
?>
