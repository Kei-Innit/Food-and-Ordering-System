<?php
session_start();
include 'db_connection.php';

// Fetch all users from the 'pengguna' table
$query = "SELECT id_pgna, nama_pgna, no_tel, pwd, jenis_pgna, wallet_balance FROM pengguna";
$result = $conn->query($query);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengurusan Pengguna - Admin</title>
    <link rel="stylesheet" href="accmanage.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>

    <!-- Header -->
    <header class="full-width">
        <div class="header-box">
            <a href="./homemenu.php">
                <div class="logo">Restoran Ketam Udara - Admin Panel</div>
            </a>
        </div>
    </header>


    <!-- Change Wallet Balance Modal (hidden) -->
    <div id="walletModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeWalletPopup()">&times;</span>
            <h2>Ubah Baki Dompet</h2>
            <label for="newWalletBalance">Baki Dompet Baharu (RM):</label>
            <input type="number" id="newWalletBalance" step="0.01" min="0" placeholder="Masukkan nilai">

            <div class="modal-actions">
                <button class="cancel-btn" onclick="closeWalletPopup()">Batal</button>
                <button class="confirm-btn" onclick="saveWalletBalance()">Sahkan</button>
            </div>
        </div>
    </div>


    <!-- Edit User Modal (hidden) -->
    <div id="editUserModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeEditPopup()">&times;</span>
            <h2>✏️ Ubah Butiran</h2>

            <form id="editUserForm">
                <input type="hidden" id="editUserId">

                <label for="editUserName">📛 Nama</label>
                <input type="text" id="editUserName" required>

                <label for="editUserPassword">🔑 Kata Laluan</label>
                <input type="text" id="editUserPassword" required>

                <label for="editUserPhone">📞 Nombor Telefon</label>
                <input type="text" id="editUserPhone" required>

                <div class="modal-actions">
                    <button type="button" class="cancel-btn" onclick="closeEditPopup()">Batal</button>
                    <button type="button" class="confirm-btn" onclick="saveUserChanges()">Kemaskini Perubahan</button>
                </div>
            </form>
        </div>
    </div>





    <!-- User Management Container -->
    <div class="user-management-container">
        <div class="user-management-header">
            <button class="register-user-btn" onclick="window.location.href='register_user_adm.php'">
                <i class="fa-solid fa-user-plus"></i> 
                Daftar Pengguna
            </button>

            <button class="batch-upload-btn" onclick="window.location.href='batch_upload_user.php'">
                <i class="fa-solid fa-file-upload"></i> 
                Muat Naik Batch
            </button>
            
            <input type="text" id="search-bar" placeholder="🔍 Cari berdasarkan #ID, $Jenis, Nama, atau Nombor Telefon" oninput="filterUsers()">
        </div>

        <!-- User Table -->
        <table class="user-table">
            <thead>
                <tr>
                    <th>ID Pengguna</th>
                    <th>Nama</th>
                    <th>Nombor Telefon</th>
                    <th>Kata Laluan</th>
                    <th>Jenis Pengguna</th>
                    <th>Baki Dompet</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <!-- User Data Table -->
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($user = $result->fetch_assoc()): ?>
                        <tr class="user-entry"
                            data-id="<?= $user['id_pgna'] ?>" 
                            data-name="<?= htmlspecialchars($user['nama_pgna']) ?>" 
                            data-phone="<?= htmlspecialchars($user['no_tel']) ?>"
                            data-type="<?= htmlspecialchars($user['jenis_pgna']) ?>">
                            
                            <td class="resizable-text resizable-large">#<?= $user['id_pgna'] ?></td>
                            <td class="resizable-text resizable-large"><?= htmlspecialchars($user['nama_pgna']) ?></td>
                            <td class="resizable-text resizable-large"><?= htmlspecialchars($user['no_tel']) ?></td>
                            <td>
                                <input type="password" value="<?= htmlspecialchars($user['pwd']) ?>" class="password-field" disabled>
                                <button class="toggle-password">
                                    <i class="fa-solid fa-eye"></i>
                                </button> <!-- Password display button -->
                            </td>
                            <td class="resizable-text resizable-large"><?= htmlspecialchars($user['jenis_pgna']) ?></td>
                            <td class="resizable-text resizable-large">RM <?= number_format($user['wallet_balance'], 2) ?></td>
                            <td>
                                <button class="edit-user-btn" onclick="openEditPopup(<?= $user['id_pgna'] ?>, '<?= htmlspecialchars($user['nama_pgna']) ?>', '<?= htmlspecialchars($user['pwd']) ?>', '<?= htmlspecialchars($user['no_tel']) ?>')">
                                    <i class="fa-solid fa-pen"></i> 
                                    Ubah
                                </button>
                                <button class="terminate-btn" onclick="terminateUser(<?= $user['id_pgna'] ?>)">
                                    <i class="fa-solid fa-ban"></i>
                                     Padam
                                </button>

                                <?php if ($user['jenis_pgna'] === "admin"): ?>
                                    <button class="remove-admin-btn" onclick="removeAdmin(<?= $user['id_pgna'] ?>)">
                                        <i class="fa-solid fa-user-minus"></i> 
                                        Buang Admin
                                    </button>
                                <?php else: ?>
                                    <button class="make-admin-btn" onclick="makeAdmin(<?= $user['id_pgna'] ?>)">
                                        <i class="fa-solid fa-user-shield"></i> 
                                        Jadikan Admin
                                    </button>
                                <?php endif; ?>

                                <button class="change-wallet-btn" onclick="openWalletPopup(<?= $user['id_pgna'] ?>, <?= $user['wallet_balance'] ?>)">
                                    <i class="fa-solid fa-dollar-sign"></i>
                                     Ubah Baki
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7">No users found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <p class="footer">© Hak Cipta Wakdi Culinary Dominion</p>
    </div>





    <script>

        // Search bar function
        function filterUsers() {
            let query = document.getElementById("search-bar").value.trim().toLowerCase();
            let users = document.querySelectorAll(".user-entry");

            let isIdSearch = query.startsWith("#");
            let isTypeSearch = query.startsWith("$");


            if (isIdSearch || isTypeSearch) {
                query = query.substring(1);
            }

            users.forEach(user => {
                let userId = user.getAttribute("data-id").toLowerCase();
                let userName = user.getAttribute("data-name").toLowerCase();
                let userPhone = user.getAttribute("data-phone").toLowerCase();
                let userType = user.getAttribute("data-type").toLowerCase();
                let row = user.closest("tr"); // Get corresponding table row


                let match = false;

                if (isIdSearch){
                    match = userId.includes(query);
                } else if (isTypeSearch) {
                    match = userType.includes(query);
                } else {
                    match = userId.includes(query) || userName.includes(query) || userPhone.includes(query);
                }

                row.classList.toggle("hidden", !match);

            });
        }


        // Disable background scroll
        function disableScroll() {
            document.body.style.overflow = "hidden";
        }

        function enableScroll() {
            document.body.style.overflow = "";
        }


        // Toggle Password Visibility
        document.querySelectorAll(".toggle-password").forEach(button => {
            button.addEventListener("click", function () {
                let passwordField = this.previousElementSibling;
                if (passwordField.type === "password") {
                    passwordField.type = "text";
                } else {
                    passwordField.type = "password";
                }
            });
        });

        // Edit modal functions
        function openEditPopup(id, name, password, phone) {
            document.getElementById("editUserId").value = id;
            document.getElementById("editUserName").value = name;
            document.getElementById("editUserPassword").value = password;
            document.getElementById("editUserPhone").value = phone;

            document.getElementById("editUserModal").style.display = "flex";
            setTimeout(() => {
                window.scrollTo(0, 0);
                disableScroll(); // ✅ Move to top and disable scrolling
            }, 15);
        }

        function closeEditPopup() {
            document.getElementById("editUserModal").style.display = "none";
            enableScroll();
        }

        function saveUserChanges() {
            let id = document.getElementById("editUserId").value;
            let name = document.getElementById("editUserName").value;
            let password = document.getElementById("editUserPassword").value;
            let phone = document.getElementById("editUserPhone").value;

            fetch("edit_user_adm.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `id_pgna=${encodeURIComponent(id)}&nama_pgna=${encodeURIComponent(name)}&pwd=${encodeURIComponent(password)}&no_tel=${encodeURIComponent(phone)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("✅ Butiran pengguna dikemaskini");
                    closeEditPopup();
                    location.reload();
                } else {
                    alert("❌ Gagal mengemaskini butiran: " + data.message);
                }
            })
            .catch(error => console.error("Error:", error));
        }




        // Terminate User Functions
        function terminateUser(id_pgna) {
            if (!confirm("❌ Adakah anda pasti mahu menghapuskan pengguna ini")) return;

            fetch("terminate_user.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `id_pgna=${encodeURIComponent(id_pgna)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("✅ Pengguna telah dihapuskan");
                    location.reload();
                } else {
                    alert("❌ Gagal menghapuskan pengguna: " + data.message);
                }
            })
            .catch(error => console.error("Error:", error));
        }



        // Make Admin Functions - change from pengguna to admin
        function makeAdmin(id_pgna) {
            if (!confirm("⭐ Anda pasti ingin memberi kuasa Admin kepada pengguna ini?")) return;

            fetch("make_admin.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `id_pgna=${encodeURIComponent(id_pgna)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("✅ Jenis Pengguna berjaya dikemaskini");
                    location.reload();
                } else {
                    alert("❌ Gagal mengemaskini Jenis Pengguna: " + data.message);
                }
            })
            .catch(error => console.error("Error:", error));
        }


        // Remove Admin Function - change from admin to pengguna
        function removeAdmin(id_pgna) {
            if (!confirm("🔻 Anda pasti ingin membatalkan kuasa Admin pengguna ini?")) return;

            fetch("remove_admin.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `id_pgna=${encodeURIComponent(id_pgna)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("✅ Jenis Pengguna berjaya dikemaskini");
                    location.reload();
                } else {
                    alert("❌ Gagal mengemaskini Jenis Pengguna: " + data.message);
                }
            })
            .catch(error => console.error("Error:", error));
        }




        // Wallet Functions - Open, Close, Save
        function openWalletPopup(id_pgna, currentBalance) {
            let modal = document.getElementById("walletModal");
            modal.style.display = "flex";
            modal.setAttribute("data-user-id", id_pgna); // ✅ Store user ID
            document.getElementById("newWalletBalance").value = parseFloat(currentBalance).toFixed(2);
            setTimeout(() => {
                window.scrollTo(0, 0);
                disableScroll(); // ✅ Move to top and disable scrolling
            }, 15);
        }


        function closeWalletPopup() {
            let modal = document.getElementById("walletModal");

            if (modal) {
                modal.style.display = "none"; // ✅ Hide modal properly
                enableScroll();
            }
        }


        function saveWalletBalance() {
            let modal = document.getElementById("walletModal");
            let id_pgna = modal.getAttribute("data-user-id"); // ✅ Get stored user ID
            let newBalance = document.getElementById("newWalletBalance").value;

            if (newBalance === "" || newBalance < 0) {
                alert("❌ Amaun tidak sah");
                return;
            }

            console.log("Sending request with:", { id_pgna, newBalance }); // ✅ Debugging

            fetch("update_wallet.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `id_pgna=${encodeURIComponent(id_pgna)}&wallet_balance=${encodeURIComponent(newBalance)}`
            })
            .then(response => response.json())
            .then(data => {
                console.log("Server response:", data); // ✅ Debugging

                if (data.success) {
                    alert("✅ Baki dompet berjaya dikemaskini");
                    closeWalletPopup();
                    location.reload();
                } else {
                    alert("❌ Baki dompet gagal dikemaskini: " + data.message);
                }
            })
            .catch(error => console.error("Error:", error));
        }
        // End of Wallet Functions




        
        
    </script>


    <?php include 'btn_ctrl.php'; ?>
</body>
</html>
