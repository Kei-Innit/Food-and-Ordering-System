<?php
include 'db_connection.php';
include 'session_check.php';

// Ensure user is logged in
if (!isset($_SESSION['id_pgna'])) {
    header("Location: login.php");
    exit();
}

// Fetch user details
$user_id = $_SESSION['id_pgna'];
$query = "SELECT id_pgna, nama_pgna, no_tel, pwd FROM pengguna WHERE id_pgna = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tetapan Pengguna</title>
    <link rel="stylesheet" href="settings.css">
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
                <button class="circle-btn" onclick="redirectTo('./order.php')">
                    <i class="fa-solid fa-calendar-plus"></i> <!-- Always Visible -->
                </button>
            <?php endif; ?>
        </div>
    </header>


    <div class="settings-container">
        <h2>Maklumat dan Tetapan</h2>
        
        <div class="setting-item">
            <label>ID Pengguna:</label>
            <span id="userIdDisplay" class="user-id"> <?= htmlspecialchars($user['id_pgna']) ?> </span>
            <input type="text" id="userIdInput" class="user-id hidden" value="<?= htmlspecialchars($user['id_pgna']) ?>" disabled>
        </div>


        <div class="setting-item">
            <label>Nama Pengguna:</label>
            <span id="nameDisplay"> <?= htmlspecialchars($user['nama_pgna']) ?> </span>
            <input type="text" id="nameInput" class="hidden" value="<?= htmlspecialchars($user['nama_pgna']) ?>">
        </div>


        <div class="setting-item">
            <label>Nombor Telefon:</label>
            <span id="phoneDisplay"> <?= htmlspecialchars($user['no_tel']) ?> </span>
            <input type="text" id="phoneInput" class="hidden" value="<?= htmlspecialchars($user['no_tel']) ?>">
        </div>


        <div class="setting-item">
            <label>Kata Laluan:</label>
            <input type="password" id="passwordInput" class="borderless" value="<?= htmlspecialchars($user['pwd']) ?>" disabled>
            <button class="toggle-password" onclick="togglePassword()">
                <i class="fa-solid fa-eye"></i>
            </button>
        </div>




        <button id="editButton" onclick="toggleEdit()">
            <i class="fa-solid fa-pen"></i>
            Ubah
        </button>
        <div id="editModeButtons" class="hidden">
            <button id="saveButton" onclick="saveChanges()">
                <i class="fa-solid fa-floppy-disk"></i>
                Ubah
            </button>
            <button id="cancelButton" onclick="cancelEdit()">
                <i class="fa-solid fa-circle-xmark"></i>
                Batal
            </button>
        </div>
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




        function toggleEdit() {
            // Enable editing for fields
            document.querySelectorAll('.setting-item input').forEach(input => {
                input.classList.add('editable');
                input.disabled = false;
            });

            // Hide Edit button, show Save & Cancel
            document.getElementById('editButton').classList.add('hidden');
            document.getElementById('editModeButtons').classList.remove('hidden');
            // Show input fields, hide text spans
            document.getElementById('nameDisplay').classList.add('hidden');
            document.getElementById('nameInput').classList.remove('hidden');
            document.getElementById('phoneDisplay').classList.add('hidden');
            document.getElementById('phoneInput').classList.remove('hidden');
            document.getElementById('passwordInput').disabled = false;
        }


        function cancelEdit() {
            // Hide input fields, show text spans
            // Restore name display
            document.getElementById('nameDisplay').classList.remove('hidden');
            document.getElementById('nameInput').classList.add('hidden');
            document.getElementById('nameInput').value = document.getElementById('nameDisplay').innerText; // Reset input


            // Restore phone num display
            document.getElementById('phoneDisplay').classList.remove('hidden');
            document.getElementById('phoneInput').classList.add('hidden');
            document.getElementById('phoneInput').value = document.getElementById('phoneDisplay').innerText; // Reset input

            // Restore password display
            document.getElementById('passwordInput').disabled = true;
            document.getElementById('passwordInput').classList.remove('editable');
            document.getElementById('passwordInput').value = document.getElementById('passwordInput').defaultValue;

            // Toggle buttons back
            document.getElementById('editButton').classList.remove('hidden');
            document.getElementById('editModeButtons').classList.add('hidden');
        }



        function saveChanges() {
            let updatedName = document.getElementById('nameInput').value;
            let updatedPhone = document.getElementById('phoneInput').value;
            let updatedPassword = document.getElementById('passwordInput').value;

            // Send data to PHP using fetch
            fetch('settings_update.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `nama_pgna=${encodeURIComponent(updatedName)}&no_tel=${encodeURIComponent(updatedPhone)}&pwd=${encodeURIComponent(updatedPassword)}`
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    // Update displayed values with refresh
                    setTimeout(() => { location.reload(); }, 600);

                    // Reset UI to display mode
                    cancelEdit();
                }
            })
            .catch(error => console.error('Error:', error));
        }

        
        function togglePassword() {
            let passInput = document.getElementById('passwordInput');
            passInput.type = passInput.type === 'password' ? 'text' : 'password';
        }

    </script>
</body>
</html>
