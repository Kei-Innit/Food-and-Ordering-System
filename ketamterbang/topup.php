<?php 
include "session_check.php"; // ✅ Ensure session is active
$id_pgna = $_SESSION['id_pgna']; // ✅ Get user ID from session
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Nilai - Dompet</title>
    <link rel="stylesheet" href="topup.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>

    <div class="container">
        <header class="full-width">
            <div class="header-box" onclick="redirectTo('./homemenu.php')">
                <a href="./homemenu.php">
                    <div class="logo">Restoran Ketam Udara</div>
                </a>
            </div>
            <!--Button navigation-->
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



    <div class="modal" id="topupModal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <p id="modalMessage">Please pay RM 0 at counter and wait for balance to be added.</p>
            <p class="user-id-text">ID Pengguna: <span id="userIdDisplay"><?php echo $id_pgna; ?></span></p>
        </div>
    </div>

    <!-- Top Up Container -->
    <div class="topup-container">
        <div class="topup-header">Tambah Baki Dompet</div>

        <div class="topup-options">
            <button class="amount-btn" data-amount="10">RM 10</button>
            <button class="amount-btn" data-amount="20">RM 20</button>
            <button class="amount-btn" data-amount="50">RM 50</button>
            <button class="amount-btn" data-amount="100">RM 100</button>
        </div>

        <button class="proceed-btn">Teruskan</button>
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


        // Handle button click & highlight selection
        document.querySelectorAll('.amount-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('selected'));
                this.classList.add('selected');
            });
        });



        let selectedAmount = null;

        // Ensure modal is hidden on page load
        window.onload = function() {
            document.getElementById('topupModal').style.display = 'none';
        };

        document.querySelectorAll('.amount-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('selected'));
                this.classList.add('selected');
                selectedAmount = this.dataset.amount;
            });
        });

        document.querySelector('.proceed-btn').addEventListener('click', function() {
            if (selectedAmount) {
                document.getElementById('modalMessage').textContent = `Sila tunjuk ID Pengguna dan bayar RM ${selectedAmount} di kaunter dan tunggu hingga baki ditambah.`;
                document.getElementById('topupModal').style.display = 'flex';
            } else {
                alert('Sila pilih amaun tambahan');
            }
        });

        document.querySelector('.close-btn').addEventListener('click', function() {
            document.getElementById('topupModal').style.display = 'none';
        });
    </script>

</body>
</html>
