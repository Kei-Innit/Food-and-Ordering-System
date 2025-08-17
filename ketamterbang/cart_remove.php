<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_menu'])) {
    $id_menu = $_POST['id_menu'];

    //  Debugging : Log received item id
    error_log("Removing Item: $id_menu");

    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $index => $item) {
            if ($item['id_menu'] === $id_menu) {
                unset($_SESSION['cart'][$index]); //  Remove item from session
                $_SESSION['cart'] = array_values($_SESSION['cart']); //  Reindex and resort array
                break;
            }
        }
    }

    //  Calculate new total after removal
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['harga'] * $item['quantity'];
    }

    echo json_encode(["success" => true, "newTotal" => number_format($total, 2)]);
    exit;
} 

echo json_encode(["success" => false]);
exit;
