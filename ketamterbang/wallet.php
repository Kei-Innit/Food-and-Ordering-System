<?php 
include "session_check.php";  // ✅ Ensure session is active
include "db_connection.php"; // ✅ Connect to the database


// ✅ Redirect to login page if user is not logged in
if (!isset($_SESSION['id_pgna'])) {
    header("Location: login.html"); // 🔄 Redirect to login page
    exit(); // 🚀 Stop further execution
}


// ✅ Get user's wallet balance
$wallet_balance = "0.00"; // Default value
if (isset($_SESSION['wallet_id'])) {
    $wallet_id = $_SESSION['wallet_id'];
    $query = "SELECT wallet_balance FROM pengguna WHERE wallet_id = '$wallet_id'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $wallet_balance = $row['wallet_balance'];
    }
}
?>

<!-- Display function-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dompet</title>
    <link rel="stylesheet" href="wallet.css">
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
                    <button class="circle-btn" onclick="redirectTo('./order.php')">
                        <i class="fa-solid fa-calendar-plus"></i> <!-- Always Visible -->
                    </button>
                    <button class="circle-btn" onclick="redirectTo('./settings.php')">
                        <i class="fa-solid fa-gear"></i> <!-- Always Visible -->
                    </button>
                <?php endif; ?>
            </div>
        </header>

        <div class="wallet-container">
            <div class="wallet-header">Baki Dompet</div>
            <div class="wallet-content">
                <p class="balance-text">Baki Semasa : </p>
                <div class="balance-box">
                    <span class="currency">RM</span>
                    <span class="amount"><?php echo number_format($wallet_balance, 2); ?></span>
                    <a href="./topup.php">
                        <button class="top-up-btn">Tambah Nilai</button>
                    </a>
                    
                </div>
            </div>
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
    </script>


</body>
</html>
