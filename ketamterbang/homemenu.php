<?php include "session_check.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Utama</title>
    <link rel="stylesheet" href="homestyle.css">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
</head>

<body>
    <div class="container">
        <header class="full-width">
            <div class="header-box">
                <div class="logo">Restoran Ketam Udara</div>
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
                    <button class="circle-btn" onclick="redirectTo('./order.php')">
                        <i class="fa-solid fa-calendar-plus"></i> <!-- Home Menu -->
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
            <!--Log out Button-->
            <a href="<?php echo ($_SESSION['jenis_pgna'] == 'guest') ? 'login.html' : 'logout.php'; ?>">
                <button class="logout-btn">
                    <?php echo ($_SESSION['jenis_pgna'] == 'guest') ? 'Log Masuk' : 'Log Keluar'; ?>
                </button>
            </a>
        </header>



        <div class="grid">
    <!-- Menu Buttons -->      
         <!-- Pesan Button -->      
            <div class="grid-item" onclick="redirectTo('./order.php', true)">
                <i class="fa-solid fa-calendar-plus"></i>
                <span class="resizable-text">Pesan</span>
            </div>
        <!-- Food Menu Button -->
            <div class="grid-item" onclick="redirectTo('./menufood.php', false)">
                <i class="fa-solid fa-calendar"></i>
                <span class="resizable-text">Menu</span>
            </div>
        <!-- Cart Button -->
            <div class="grid-item" onclick="redirectTo('./cart.php', true)">
                <i class="fa-solid fa-cart-shopping"></i>
                <span class="resizable-text">Troli</span>
            </div>
        <!-- Sejarah Button -->
            <div class="grid-item" onclick="redirectTo('./history.php', true)">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span class="resizable-text">Sejarah</span>
            </div>
        <!-- Wallet Button -->
            <div class="grid-item" onclick="redirectTo('./wallet.php', true)">
                <i class="fa-solid fa-wallet"></i>
                <span class="resizable-text">Dompet</span>
            </div>
        <!-- Settings Button -->
            <div class="grid-item" onclick="redirectTo('./settings.php', true)">
                <i class="fa-solid fa-gear"></i>
                <span class="resizable-text">Tetapan</span>
            </div>
        </div>
    </div>

    <p class="footer">© Hak Cipta Wakdi Culinary Dominion</p>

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

    </script>

    <?php include 'btn_ctrl.php'; ?>

</body>
</html>