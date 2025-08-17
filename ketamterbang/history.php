<?php
include 'session_check.php'; // ✅ Ensures session is started and user is verified
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sejarah Pesanan</title>
    <link rel="stylesheet" href="history.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <div class="container">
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
                    <button class="circle-btn" onclick="redirectTo('./order.php')">
                        <i class="fa-solid fa-calendar-plus"></i> <!-- Always Visible -->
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

        
        <div class="history-wrapper">
            <div class="history-title">
                <i class="fa-solid fa-clipboard-list"></i>
                Sejarah Pesanan
            </div>
            <div class="filter-container">
                <label for="orderFilter">Status Pesanan:</label>
                <select id="orderFilter">
                    <option value="all">📋 Semua Pesanan</option>
                    <option value="complete">✔️ Lengkap</option>
                    <option value="pending">⏳ Dalam Proses</option>
                    <option value="cancelled">❌ Dibatalkan</option>
                </select>

                <label for="startDate">Dari:</label>
                <input type="date" id="startDate">
                <label for="endDate">Hingga:</label>
                <input type="date" id="endDate">

                <button id="filterButton">Tapis</button>
            </div>
            <main id="order-history-container">
                <!-- Orders will be inserted here dynamically -->
            </main>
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


        document.addEventListener("DOMContentLoaded", function () {
            const filterDropdown = document.getElementById("orderFilter");
            const startDateInput = document.getElementById("startDate");
            const endDateInput = document.getElementById("endDate");
            const filterButton = document.getElementById("filterButton");
            const historyContainer = document.getElementById("order-history-container");

            let allOrders = []; // Store all orders for filtering

            // Fetch order history
            fetch("history_load.php")
                .then(response => response.json())
                .then(data => {
                    allOrders = data; // Store all orders globally
                    displayOrders(allOrders); // Call function to display orders initially
                })
                .catch(error => console.error("Error loading order history:", error));

            // Function to Display Orders Based on Selected Filter
            function displayOrders(filteredOrders) {
                historyContainer.innerHTML = ""; // Clear existing orders

                if (filteredOrders.length === 0) {
                    historyContainer.innerHTML = `<div class="empty-history">📭 Tiada sejarah pesanan</div>`;
                    return;
                }

                filteredOrders.forEach(order => {
                    const orderItem = document.createElement("div");
                    orderItem.classList.add("history-item");

                    let orderTypeText = order.jenis_pesan === "premis" 
                        ? `Premis (${order.no_meja ? "Meja " + order.no_meja : "Tiada Meja"})` 
                        : "Bungkus";

                    orderItem.innerHTML = `
                        <?php if ($_SESSION['jenis_pgna'] === 'admin'): ?> 
                            <div class="user-id">👤 ID Pengguna: #${order.id_pgna} (${order.nama_pgna})</div>
                        <?php endif; ?>
                        <div class="order-id">🔢 ID Pesan: #${order.id_pesan}</div>
                        <div class="order-info">
                            <div class="order-meta">
                                <span class="order-date">📅 ${order.tarikh}</span>
                                <span class="order-type">🍴 ${orderTypeText}</span>
                            </div>
                            <span class="order-status ${order.status.toLowerCase()}">
                                ${order.status === "complete" ? "✔️ Lengkap" : 
                                order.status === "pending" ? "⏳ Dalam Proses" : "❌ Dibatalkan"}
                            </span>
                        </div>
                        <div class="order-details">
                            ${order.menu_items.join(", ")}
                        </div>
                        <div class="order-total">Jumlah: RM ${order.total_price.toFixed(2)}</div>
                        <a href="receipt.php?id_pesan=${order.id_pesan}" class="view-receipt">Lihat Pesanan</a>
                        ${order.show_admin_buttons ? `
                            <div class="admin-controls">
                                <button class="mark-complete" data-id="${order.id_pesan}">✅ Semak sebagai Lengkap</button>
                                <button class="cancel-order" data-id="${order.id_pesan}">❌ Batalkan</button>
                            </div>
                        ` : ""}
                    `;
                    historyContainer.appendChild(orderItem);
                });

                // Attach event listeners for admin buttons
                document.querySelectorAll(".mark-complete").forEach(button => {
                    button.addEventListener("click", function () {
                        if (confirm("Anda pasti ingin menandakan pesanan ini sebagai Lengkap?")) {
                            updateOrderStatus(this.dataset.id, "complete");
                        }
                    });
                });

                document.querySelectorAll(".cancel-order").forEach(button => {
                    button.addEventListener("click", function () {
                        if (confirm("Anda pasti ingin membatalkan pesanan ini?")) {
                            updateOrderStatus(this.dataset.id, "cancelled");
                        }
                    });
                });
            }

            // Filter orders when button is clicked
            filterButton.addEventListener("click", function () {
                const selectedStatus = filterDropdown.value;
                const startDate = startDateInput.value ? new Date(startDateInput.value) : null;
                const endDate = endDateInput.value ? new Date(endDateInput.value) : null;

                let filteredOrders = allOrders;

                if (selectedStatus !== "all") {
                    filteredOrders = filteredOrders.filter(order => order.status.toLowerCase() === selectedStatus);
                }

                if (endDate) {
                    endDate.setHours(23, 59, 59, 999); // Extend the end date to the end of the day
                }

                // Filter by date range
                filteredOrders = filteredOrders.filter(order => {
                    const orderDate = new Date(order.tarikh); // Convert order date to Date object
                    if (startDate && orderDate < startDate) return false; // Ignore orders before start date
                    if (endDate && orderDate > endDate) return false; // Ignore orders after end date
                    return true; // Include order
                });
                displayOrders(filteredOrders);
                
            });
        });


        function updateOrderStatus(orderId, status) {
            if (status === "completed") status = "complete";

            fetch("update_status.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `id_pesan=${orderId}&status=${status}`
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    alert("Status pesanan berjaya dikemaskini");
                    location.reload(); // Refresh page to reflect changes
                } else {
                    alert("Status pesanan gagal dikemaskini " + result.error);
                }
            })
            .catch(error => console.error("Error updating order status:", error));
        }



    </script>
</body>
</html>
