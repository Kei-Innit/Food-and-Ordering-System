<?php
session_start();

// Debug: log the session cart contents to a file
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];  // Initialize cart session if not set
}
error_log("Cart session data: " . print_r($_SESSION['cart'], true));

// Include your session logic
include 'cart_session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Troli</title>
    <link rel="stylesheet" href="cart.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>

    <!-- Header -->
    <header class="full-width">
        <div class="header-box" onclick="redirectTo('./homemenu.php')">
            <a href="./homemenu.php">
                <div class="logo">Restoran Ketam Udara</div>
            </a>
        </div>
        <!--Button navigation-->
        <div class="header-buttons">
            <?php if (isset($_SESSION['jenis_pgna']) && $_SESSION['jenis_pgna'] == "admin") : ?>
                <!-- ADMIN BUTTONS -->
                <button class="circle-btn" onclick="redirectTo('./addmenu.html')">
                    <i class="fa-solid fa-plus"></i> <!-- Add Menu -->
                </button>
                <button class="circle-btn" onclick="redirectTo('./accmanage.php')">
                    <i class="fa-solid fa-user-gear"></i> <!-- Account Management -->
                </button>
            <?php elseif (isset($_SESSION['jenis_pgna']) && $_SESSION['jenis_pgna'] == "pelanggan") : ?>
                <!-- NORMAL USER BUTTONS -->
                <button class="circle-btn" onclick="redirectTo('./homemenu.php')">
                    <i class="fa-solid fa-house"></i> <!-- Home Menu -->
                </button>
                <button class="circle-btn" onclick="redirectTo('./order.php')">
                    <i class="fa-solid fa-calendar-plus"></i> <!-- Cart -->
                </button>
            <?php endif; ?>

            <?php if (isset($_SESSION['jenis_pgna']) && $_SESSION['jenis_pgna'] != "guest") : ?>
                <!-- BUTTONS VISIBLE TO LOGGED-IN USERS ONLY -->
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

    <!-- Cart Container -->
    <div class="cart-container">
        <div class="cart-header">
            <i class="fa-solid fa-cart-shopping"></i>
             Troli Anda
        </div>

        <div class="cart-items">
            <?php
            $cartItems = getCartItems();
            error_log("Cart items on page load: " . print_r($cartItems, true));
            if (empty($cartItems)) {
                echo "<p>Troli anda kosong</p>";
            } else {
                echo "<table class='cart-table'>
                        <thead>
                            <tr>
                                <th>Nama Menu</th>
                                <th>Harga seunit</th>
                                <th>Kuantiti</th>
                            </tr>
                        </thead>
                        </tbody>";
                foreach ($cartItems as $item) {
                    echo "<div class='cart-item'>";
                    echo "
                            <tr class='cart-table'>
                                <td>{$item['nama_menu']}</td>
                                <td>RM " . number_format($item['harga'], 2) . "</td>
                                <td>
                                    <input type='number' class='item-quantity' value='{$item['quantity']}' min='1' max='100' data-id='{$item['id_menu']}'>
                                    <br>
                                    <button class='remove-item' data-id='{$item['id_menu']}'>Buang</button>
                                </td>
                            </tr>";                            
                }

                echo "</tbody></table>";
            }
            ?>
        </div>

        <!-- Total & Checkout -->
        <div class="cart-footer">
            <div class="total">
                Jumlah: <span class="total-price">RM <?php echo getCartTotal(); ?></span>
            </div>
            <a href="./placeorder.php">
                <button class="checkout-btn">Semak Pesanan</button>
            </a>
            <p class="footer">© Hak Cipta Wakdi Culinary Dominion</p>
        </div>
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

        document.querySelectorAll(".item-quantity").forEach(input => {
            input.addEventListener("input", function () {
                let itemId = this.getAttribute("data-id");
                let quantity = this.value;

                fetch('cart_update.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `id_menu=${encodeURIComponent(itemId)}&quantity=${quantity}`
                }).then(response => response.json())
                  .then(data => {
                      if (data.success) {
                          document.querySelector(".total-price").innerText = "RM " + data.newTotal;
                      } else {
                          console.error("Cart update failed.");
                      }
                  });
            });
        });


        document.querySelectorAll(".remove-item").forEach(button => {
            button.addEventListener("click", function () {
                let itemId = this.getAttribute("data-id");

                fetch('cart_remove.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'id_menu=' + encodeURIComponent(itemId)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload(); //  Refresh to update cart display
                    } else {
                        console.error("Failed to remove item.");
                    }
                });
            });
        });
    </script>

</body>
<!--echo "<div class='cart-item'>
                            <span class='item-name'>{$item['nama_menu']}</span>
                            <span class='item-price'>RM " . number_format($item['harga'], 2) . "</span>
                            <input type='number' class='item-quantity' value='{$item['quantity']}' min='0' max='100' data-id='{$item['id_menu']}'>
                            <button class='remove-item' data-id='{$item['id_menu']}'>Buang</button>
                          </div>"; -->
</html>
