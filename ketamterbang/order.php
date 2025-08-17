<?php
include 'db_connection.php'; // Ensure database connection
include 'session_check.php';

// Fetch menu items from database
$selectedCategory = $_GET['category'] ?? '1'; // Default to "Hot Offer"
$query = "SELECT * FROM menu WHERE id_cat = ? ORDER BY id_menu";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $selectedCategory);
$stmt->execute();
$result = $stmt->get_result();


// Check if query was successful
if (!$result) {
    die("❌ Error fetching menu items: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Makanan</title>
    <link rel="stylesheet" href="order.css">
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

    <!-- Categories -->
    <div class="categories">
        <?php
        $categories = [
            1 => "🔥 Tawaran Hebat",
            2 => "🍛 Makanan Berat",
            3 => "🥢 Masakan Serantau",
            4 => "🍽️ Menu Ala Carte",
            5 => "🥩 Masakan Barat",
            6 => "🍹 Minuman"
        ];

        foreach ($categories as $id => $name) {
            $activeClass = ($selectedCategory == $id) ? "active" : "";
            echo "<button class='category-btn $activeClass' onclick=\"window.location.href='order.php?category=$id'\">$name</button>";
        }
        ?>
    </div>


    <!-- Food Listing -->
    <div class="food-list">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="food-item">
                <!-- Image on the left -->
                <img src="<?= htmlspecialchars($row['imej_url']) ?>" alt="<?= htmlspecialchars($row['nama_menu']) ?>" class="food-image">
                
                <!-- Food Details (Name, Description, Price) -->
                <div class="food-details">
                    <h3 class="food-name resizable-text" > <?= htmlspecialchars($row['nama_menu']) ?> </h3>
                    <p class="food-desc resizable-text resizable-small"> <?= htmlspecialchars($row['desc_menu']) ?> </p>
                    <p class="food-price resizable-text resizable-large">RM <?= number_format($row['harga'], 2) ?> </p>
                </div>
                
                <!-- Add to Cart Button -->
                <button class="add-to-cart" onclick="addToCart(<?= $row['id_menu'] ?>, '<?= htmlspecialchars($row['nama_menu']) ?>', <?= $row['harga'] ?>)">
                    <i class="fa-solid fa-cart-plus"></i>
                    Tambah ke Troli
                </button>
            </div>
        <?php endwhile; ?>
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




        function addToCart(id, name, price) {
            fetch('cart_add_item.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id_menu=' + id + '&nama_menu=' + encodeURIComponent(name) + '&harga=' + price
            }).then(response => response.json())
              .then(data => alert(data.message));
        }

        function filterMenu(categoryId) {
            document.querySelectorAll('.food-item').forEach(item => {
                if (categoryId === 'all' || item.getAttribute('data-category') === categoryId) {
                    item.classList.remove('hidden'); // ✅ Show matching items
                } else {
                    item.classList.add('hidden'); // ✅ Show matching items
                }
            });
        }

        document.addEventListener("DOMContentLoaded", function () {
            filterMenu('1'); // ✅ Auto-select "Hot Offer"
        });

    </script>
    <?php include 'btn_ctrl.php'; ?>
</body>
</html>
