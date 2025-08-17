<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_menu']) && isset($_POST['quantity'])) {
    $id_menu = (string) $_POST['id_menu'];  // Ensure ID is handled correctly
    $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 0;  // Validate quantity
    
    $quantity = max(0, min($quantity, 100)); // Ensure within valid range
    $updated = false;

    foreach ($_SESSION['cart'] as $index => $item) {
        if ($item['id_menu'] == $id_menu) {
            $_SESSION['cart'][$index]['quantity'] = $quantity;  // Ensure correct update
            $updated = true;
            break;
        }
    }


    // If item was updated, recalculate the total
    if ($updated) {
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['harga'] * $item['quantity'];  // Correct price * quantity
        }

        echo json_encode(["success" => true, "newTotal" => number_format($total, 2)]);
    } else {
        echo json_encode(["success" => false, "message" => "Item not found."]);
    }

    exit;
}

echo json_encode(["success" => false, "message" => "Invalid request"]);
exit;


?>
