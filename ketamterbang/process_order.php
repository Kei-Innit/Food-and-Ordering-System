<?php
session_start();
include_once 'db_connection.php';  // Ensure database connection

// Ensure user is logged in
if (!isset($_SESSION['id_pgna'])) {
    die("Error: User not logged in.");
}

$id_pgna = $_SESSION['id_pgna'];

// Fetch wallet balance
$sql = "SELECT wallet_balance FROM pengguna WHERE id_pgna = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_pgna);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$wallet_balance = $user ? $user['wallet_balance'] : 0;
$stmt->close();

// 🛒 Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_order'])) {
    $payment_method = $_POST['payment-method'];
    $jenis_pesan = $_POST['dining-option']; // "premis" or "bungkus"
    $no_meja = ($jenis_pesan == "premis") ? $_POST['table-number'] : null; // Table number (only if dine-in)
    $footnote = $_POST['footnote-text'] ?? ""; // Optional note

    // 🔹 Step 1: Insert into `rujukan_pesanan`
    $sql = "INSERT INTO rujukan_pesanan (id_pgna, tarikh, status, footnote, jenis_pesan, no_meja, cara_bayar) 
        VALUES (?, NOW(), 'pending', ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issss", $id_pgna, $footnote, $jenis_pesan, $no_meja, $payment_method);
    $stmt->execute();
    $id_pesan = $stmt->insert_id; // Get last inserted order ID
    $stmt->close();

    // 🔹 Step 2: Insert Items into `pesanan`
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $id_menu = $item['id_menu'];
            $quantity = $item['quantity'];
            $harga_asal = $item['harga'];
            $harga_akhir = $harga_asal * $quantity;

            $sql = "INSERT INTO pesanan (id_pesan, id_menu, bilangan, harga_asal, harga_akhir) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iiidd", $id_pesan, $id_menu, $quantity, $harga_asal, $harga_akhir);
            $stmt->execute();
            $stmt->close();
        }
    }

    $total_price = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total_price += $item['harga'] * $item['quantity']; // ✅ Correct way to sum total price
    }

    // 🔹 Step 3: Deduct Wallet Balance (If Paying with "dompet")
    $payment_method = strtolower(trim($_POST['payment-method'])); // ✅ Convert to lowercase and remove spaces
    if ($payment_method == "dompet" && $wallet_balance >= $total_price) {
        $new_balance = $wallet_balance - $total_price;
        $sql = "UPDATE pengguna SET wallet_balance = ? WHERE id_pgna = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("di", $new_balance, $id_pgna);
        if ($stmt->execute()) {
            echo "Wallet updated successfully!";
        } else {
            echo "Error updating wallet: " . $stmt->error;
        }
        $stmt->close();
    }

    

    // Clear cart after order is placed
    unset($_SESSION['cart']);

    // Redirect to e-receipt page
    header("Location: receipt.php?id_pesan=$id_pesan");
    exit();
}
?>
