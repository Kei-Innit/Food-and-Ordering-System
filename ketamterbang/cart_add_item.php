<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_menu = $_POST['id_menu'];
    $nama_menu = $_POST['nama_menu'];
    $harga_menu = $_POST['harga'];

    // Ensure cart exists in session
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = []; // Initialize session cart if not already set
    }

    // Check if item already exists in the cart
    $exists = false;

    foreach ($_SESSION['cart'] as &$cartItem) {
        if ($cartItem['id_menu'] == $id_menu) {  // Ensure unique identifier (id_menu)
            $cartItem['quantity'] += 1;  // Increase quantity if item already in cart
            $exists = true;
            break;
        }
    }

    // If item does not exist in the cart, add it
    if (!$exists) {
        $_SESSION['cart'][] = [
            'id_menu' => $id_menu,  // Unique identifier for the food item
            'nama_menu' => $nama_menu,  // Item's name
            'harga' => $harga_menu,  // Item's price
            'quantity' => 1  // Default quantity
        ];
    }

    echo json_encode(["success" => true, "message" => "✅ Item telah ditambahkan"]);
    exit;
} else {
    echo json_encode(["success" => false, "message" => "❌ Gagal ditambah"]);
    exit;
}

?>