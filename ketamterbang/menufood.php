<?php
include 'db_connection.php';  // ✅ Ensure database connection is established first
include 'session_check.php';  // ✅ Check user session type (guest, pelanggan, admin)


$selectedCategory = $_GET['category'] ?? '1'; // ✅ Default to "Hot Offer" (id_cat = 1)

$query = "SELECT * FROM menu WHERE id_cat = ? ORDER BY id_menu";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $selectedCategory);
$stmt->execute();
$result = $stmt->get_result();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Restoran</title>
    <link rel="stylesheet" href="order.css">
    <!-- Font Awesome Icons -->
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




    <div id="editMenuModal" class="modal">
        <div class="modal-content">
            <h2>Ubah Maklumat Menu</h2>
            <form id="editMenuForm" enctype="multipart/form-data">
                <input type="hidden" id="menuId">

                <label for="menuName">Nama Hidangan:</label>
                <input type="text" id="menuName" class="input-field">

                <label for="menuPrice">Harga (RM):</label>
                <input type="text" id="menuPrice" class="input-field">

                <label for="menuDesc">Penerangan:</label>
                <textarea id="menuDesc" class="input-field textarea-field"></textarea>

                <label for="menuCategory">Kategori:</label>
                <select id="menuCategory" class="input-field">
                    <!-- Options will be populated dynamically -->
                </select>

                <!-- Display Current Image -->
                <label>Gambar Semasa:</label>
                <img id="menuCurrentImage" src="" class="edit-menu-img">

                <label for="menuImage">Tukar Gambar (Pilihan):</label>
                <input type="file" id="menuImage" class="input-field">

                <div class="modal-buttons">
                    <button type="button" class="save-btn" onclick="saveMenuChanges()">
                        <i class="fa-solid fa-floppy-disk"></i>    
                        Simpan Ubahan
                    </button>
                    <button type="button" class="cancel-btn" onclick="closeEditPopup()">
                        <i class="fa-solid fa-circle-xmark"></i>    
                        Batalkan
                    </button>
                </div>
            </form>
        </div>
    </div>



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
            echo "<button class='category-btn $activeClass' onclick=\"window.location.href='menufood.php?category=$id'\">$name</button>";
        }
        ?>
    </div>


    <!-- Food Listing -->
    <div class="food-list">
        <?php

        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>
            <div class="food-item">
                <!-- Food Image -->
                <img src="<?= htmlspecialchars($row['imej_url']) ?>" alt="<?= htmlspecialchars($row['nama_menu']) ?>" class="food-image">

                <!-- Food Details -->
                <div class="food-details">
                    <h3 class="food-name resizable-text"><?= htmlspecialchars($row['nama_menu']) ?></h3>
                    <p class="food-desc resizable-text resizable-small"><?= htmlspecialchars($row['desc_menu']) ?></p>
                    <p class="food-price resizable-text resizable-large">RM <?= number_format($row['harga'], 2) ?></p>
                </div>

                <!-- Admin Edit Button -->
                <?php if (isset($_SESSION['jenis_pgna']) && $_SESSION['jenis_pgna'] === 'admin'): ?>
                    <div class="menu-actions">
                        <button class="edit-menu-btn" onclick="openEditPopup(<?= $row['id_menu'] ?>)">
                            <i class="fa-solid fa-pen"></i>
                            Ubah
                        </button>
                        <button class="delete-menu-btn" onclick="confirmDelete(<?= $row['id_menu'] ?>)">
                            <i class="fa-solid fa-trash-can"></i>
                            Padam
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        <?php endwhile; endif; ?>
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

        // Disable background scroll

        let scrollPosition = 0;

        function disableScroll() {
            window.scrollTo(0, 0); // Scroll to top
            scrollPosition = window.scrollY;
            document.body.style.position = 'fixed';
            document.body.style.top = `-${scrollPosition}px`;
            document.body.style.left = '0';
            document.body.style.right = '0';
            document.body.style.overflow = 'hidden';
        }

        function enableScroll() {
            document.body.style.position = '';
            document.body.style.top = '';
            document.body.style.left = '';
            document.body.style.right = '';
            document.body.style.overflow = '';
            window.scrollTo(0, scrollPosition);
        }


        function confirmDelete(menuId) {
            if (confirm("❗ Anda pasti ingin mengahpuskan menu ini?")) {
                fetch(`delete_menu.php?id=${menuId}`, {
                    method: "GET"
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    if (data.success) location.reload(); // Refresh page if successful
                })
                .catch(error => console.error("Error:", error));
            }
        }



        function openEditPopup(menuId) {
            disableScroll(); // Disable scroll when modal is open
            fetch(`get_menu_details.php?id=${menuId}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('menuId').value = data.id_menu;
                    document.getElementById('menuName').value = data.nama_menu;
                    document.getElementById('menuPrice').value = data.harga;
                    document.getElementById('menuDesc').value = data.desc_menu;
                    
                    let categorySelect = document.getElementById('menuCategory');
                    categorySelect.innerHTML = ''; // Clear the select element
                    // Fetch all categories from the database
                    fetch('get_categories.php')
                        .then(response => response.json())
                        .then(categories => {
                            categories.forEach(category => {
                                let option = document.createElement('option');
                                option.value = category.id_cat;
                                option.text = category.nama_cat; // Use the category name instead of the id
                                if (category.id_cat == data.id_cat) {
                                    option.selected = true; // Select the current category
                                }
                                categorySelect.appendChild(option);
                            });
                        })
                        .catch(error => console.error('Error fetching categories:', error));



                    // Show current image in the modal
                    let menuImage = document.getElementById('menuCurrentImage');
                    menuImage.src = data.imej_url; //  Set image source
                    menuImage.style.display = "block"; // Visible
                    

                    let modal = document.getElementById('editMenuModal');
                    modal.classList.add("show");
                    document.getElementById('modalOverlay').style.display = "block";
                    window.scrollTo(0,0);
                    disableScroll();
                })
                .catch(error => console.error('Error fetching menu details:', error));
        }


        function closeEditPopup() {
            enableScroll(); // Enable scroll when modal is closed
            let modal = document.getElementById('editMenuModal');
            let overlay = document.getElementById('modalOverlay');

            modal.classList.remove("show");
            overlay.style.display = "none";
            enableScroll();
        }


        function saveMenuChanges() {
            let formData = new FormData();
            formData.append('id_menu', document.getElementById('menuId').value);
            formData.append('nama_menu', document.getElementById('menuName').value);
            formData.append('harga', document.getElementById('menuPrice').value);
            formData.append('id_cat', document.getElementById('menuCategory').value);
            formData.append('desc_menu', document.getElementById('menuDesc').value);

            // ✅ Append image file (only if selected)
            let imageInput = document.getElementById('menuImage');
            if (imageInput.files.length > 0) {
                formData.append('menuImage', imageInput.files[0]);
            }

            fetch('update_menu.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                if (data.success) location.reload(); // ✅ Refresh page after saving
            })
            .catch(error => console.error('Error:', error));
        }



    </script>


    <?php include 'btn_ctrl.php'; ?>
</body>
</html>
