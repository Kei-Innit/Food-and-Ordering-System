<?php
include_once 'session_check.php'; // ✅ Ensure session is checked before proceeding
include_once 'db_connection.php';  // ✅ Ensures database connection

// Ensure user is logged in
if (!isset($_SESSION['id_pgna'])) {
    die("Error: User not logged in.");
}

// Fetch wallet balance using MySQLi
$id_pgna = $_SESSION['id_pgna'];
$sql = "SELECT wallet_balance FROM pengguna WHERE id_pgna = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_pgna);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$wallet_balance = $user ? $user['wallet_balance'] : 0;

// Close statement
$stmt->close();
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order - Restoran Ketam Udara</title>
    <link rel="stylesheet" href="placeorder.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>

    <header class="full-width">
        <div class="header-box">
            <a href="./homemenu.php">
                <div class="logo">Restoran Ketam Udara</div>
            </a>
        </div>


        <div class="header-buttons">
            <?php if ($_SESSION['jenis_pgna'] == "admin") : ?>
                <!-- ✅ ADMIN BUTTONS -->
                <button class="circle-btn" onclick="redirectTo('./addmenu.html')">
                    <i class="fa-solid fa-plus"></i> <!-- Add Menu -->
                </button>
                <button class="circle-btn" onclick="redirectTo('./accmanage.php')">
                    <i class="fa-solid fa-user-gear"></i> <!-- Account Management -->
                </button>
            <?php elseif ($_SESSION['jenis_pgna'] == "pelanggan") : ?>
                <!-- ✅ NORMAL USER BUTTONS -->
                <button class="circle-btn" onclick="redirectTo('./homemenu.php')">
                    <i class="fa-solid fa-house"></i> <!-- Home Menu -->
                </button>
                <button class="circle-btn" onclick="redirectTo('./cart.php')">
                    <i class="fa-solid fa-cart-shopping"></i> <!-- Cart -->
                </button>
            <?php endif; ?>

            <!-- ✅ BUTTONS VISIBLE TO LOGGED-IN USERS ONLY -->
            <?php if ($_SESSION['jenis_pgna'] != "guest") : ?>
                <button class="circle-btn" onclick="redirectTo('./history.php')">
                    <i class="fa-solid fa-clock-rotate-left"></i> <!-- Always Visible -->
                </button>
                <button class="circle-btn" onclick="redirectTo('./wallet.php')">
                    <i class="fa-solid fa-wallet"></i> <!-- Always Visible -->
                </button>
                <button class="circle-btn" onclick="redirectTo('./settings.php')">
                    <i class="fa-solid fa-gear"></i> <!-- Always Visible -->
                </button>
            <?php endif; ?>
        </div>
    </header>

    <div class="order-container">
        <div class="order-header">Sahkan Pesanan Anda</div>

        <!-- Order List -->
        <div class="order-list">
            <div class="label-list">
                <span class="label-name">Nama Menu</span>
                <span class="label-quantity">Kuantiti</span>
                <span class="label-price">Harga/Unit</span>
                <span class="label-total">Jumlah</span>
            </div>
            <?php
            $total = 0; // ✅ Initialize $total to avoid undefined variable error
            if (!empty($_SESSION['cart'])) {
                $total = 0;
                foreach ($_SESSION['cart'] as $item) {
                    $item_total = $item['harga'] * $item['quantity'];
                    $total += $item_total;
                    echo "
                    <div class='order-item'>
                        <span class='item-name'>🍔 {$item['nama_menu']}</span>
                        <span class='item-quantity'>x{$item['quantity']}</span>
                        <span class='item-price'>RM " . number_format($item['harga'], 2) . "</span>
                        <span class='item-total'>RM " . number_format($item_total, 2) . "</span>
                    </div>";
                }
            } else {
                echo "<p>Troli anda kosong</p>";
            }
            ?>
        </div>

        <!-- Total Price -->
        <div class="total-price">
            <span>Jumlah:</span> <span class="bold-price">RM <?= number_format($total, 2) ?></span>
        </div>

        <!-- Payment and Dining Options (Unchanged) -->
        <form method="POST" action="process_order.php" onsubmit="return validateOrder();">
            <div class="payment-method">
                <label>Cara Pembayaran</label>
                <div class="wallet-balance">
                    <i class="fa-solid fa-wallet"></i>
                     Baki Dompet: 
                    <span id="wallet-amount">RM <?= number_format($wallet_balance, 2) ?></span>
                </div>
                <select id="payment-method" name="payment-method">
                    <option value="dompet"> Dompet</option>
                    <option value="tunai"> Tunai Di Kaunter</option>
                </select>
            </div>

            <div class="dine-option">
                <label>
                    <i class="fa-solid fa-utensils"></i>
                     Jenis Pesanan:
                </label>
                <select id="dining-option" name="dining-option" onchange="toggleTableSelection()">
                    <option value="bungkus">🥡 Bungkus</option>
                    <option value="premis">🍽️ Makan Di Premis</option>
                </select>
            </div>

            <div class="table-selection hidden" id="table-selection">
                <label>🪑 Pilih Meja:</label>
                <select id="table-number" name="table-number">
                    <option value="">-- Pilih Meja --</option>
                    <?php for ($i = 1; $i <= 15; $i++) {
                        echo "<option value='$i'>Meja $i</option>";
                    } ?>
                </select>
            </div>

            <div class="footnote">
                <label>
                    <i class="fa-solid fa-file-pen"></i>
                    Pesanan Khas / Nota Kaki :
                </label>
                <textarea id="footnote-text" name="footnote-text" placeholder="Tuliskan pesanan anda..."></textarea>
            </div>

            <button type="submit" name="confirm_order" class="confirm-btn"><i class="fa-solid fa-circle-check"></i> Sahkan Tempahan</button>
        </form>
        <p class="footer">© Hak Cipta Wakdi Culinary Dominion</p>
    </div>


    <script>

        function redirectTo(url, requiresLogin) {
            <?php if (!isset($_SESSION['id_pgna'])) : ?> // ✅ If user is NOT logged in
                if (requiresLogin) {
                    window.location.href = "login.html"; // ✅ Redirect to login page
                    return;
                }
            <?php endif; ?>
            
            window.location.href = url; // ✅ Proceed if user is logged in
        }




        document.querySelector("form").addEventListener("submit", function (event) {
            let paymentMethod = document.getElementById("payment-method").value;
            let walletBalance = parseFloat(document.getElementById("wallet-amount").innerText.replace(/[^\d.]/g, "")); // ✅ Removes non-numeric characters
            let totalPrice = parseFloat(document.querySelector(".bold-price").innerText.replace(/[^\d.]/g, "")); // ✅ Ensures proper number conversion

            console.log("Wallet Balance:", walletBalance); // Debugging log
            console.log("Total Price:", totalPrice); // Debugging log

            if (paymentMethod === "dompet" && walletBalance < totalPrice) {
                event.preventDefault(); // Prevent form submission
                alert("❌ Tidak cukup baki dalam dompet! Sila pilih pembayaran tunai.");
            }
        });



         function toggleTableSelection() {
            let diningOption = document.getElementById("dining-option").value;
            let tableSelection = document.getElementById("table-selection");

            if (diningOption === "premis") {
                tableSelection.style.display = "block"; // Show the table selection
            } else {
                tableSelection.style.display = "none"; // Hide it for takeaway
            }
        }

        // Run on page load to ensure the correct state
        document.addEventListener("DOMContentLoaded", function () {
            toggleTableSelection(); // Ensure correct visibility when page loads
        });

        // Add event listener to detect dropdown change
        document.getElementById("dining-option").addEventListener("change", toggleTableSelection);


        function validateOrder() {
            let cartItems = document.querySelectorAll(".order-item"); 
            if (cartItems.length === 0) {
                alert("❌ Troli anda kosong. Sila tambahkan item ke dalam troli.");
                return false; // Prevent form submission
            }
            return true; // Allow order placement
        }
    </script>

</body>
</html>
