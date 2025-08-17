<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengguna Manual -  Admin</title>
    <link rel="stylesheet" href="register_user_adm.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>

    <!-- Header -->
    <header class="full-width">
        <div class="header-box" onclick="redirectTo('./accmanage.php')">
            <a href="./accmanage.php">
                <div class="logo">Restoran Ketam Udara - Admin Panel</div>
            </a>
        </div>
    </header>

    <!-- Register User Container -->
    <div class="register-container">
        <div class="register-header">
            <i class="fa-solid fa-user-plus"></i>
             Daftar Pengguna Baharu
        </div>

        <!-- Success/Error Message -->
        <?php if (isset($_GET['status'])): ?>
            <div class="status-message <?= $_GET['status'] === 'success' ? 'success' : 'error' ?>">
                <?= htmlspecialchars($_GET['message']); ?>
            </div>
        <?php endif; ?>

        <form id="admin-register-form" action="manual_register.php" method="POST">
            <div class="input-group">
                <label>
                    <i class="fa-solid fa-user-tag"></i>
                    Nama Pengguna
                </label>
                <input type="text" name="nama_pgna" placeholder="Masukkan nama" required>
            </div>

            <div class="input-group">
                <label>
                    <i class="fa-solid fa-phone"></i>
                    Nombor Telefon
                </label>
                <input type="text" name="no_tel" placeholder="Masukkan nombor telefon" required>
            </div>

            <div class="input-group">
                <label>
                    <i class="fa-solid fa-key"></i>
                    Kata Laluan
                </label>
                <input type="password" name="pwd" placeholder="Setkan kata laluan" required>
            </div>

            <div class="input-group">
                <label>
                    <i class="fa-solid fa-user-shield"></i>
                     Jenis Pengguna
                    </label>
                <select name="jenis_pgna" required>
                    <option value="pelanggan">Pelanggan</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <button type="submit" class="register-btn">
                <i class="fa-solid fa-circle-check"></i>
                Daftar Pengguna
            </button>
        </form>
        <p class="footer">© Hak Cipta Wakdi Culinary Dominion</p>
    </div>

    <script>
        function redirectTo(url) {
            window.location.href = url;
        }

        document.getElementById('admin-register-form').addEventListener('submit', function(event) {
            // Get form data
            var nama_pgna = document.getElementsByName('nama_pgna')[0].value.trim();
            var no_tel = document.getElementsByName('no_tel')[0].value.trim();
            var pwd = document.getElementsByName('pwd')[0].value;

            // Username validation
            if (nama_pgna.length < 3 || nama_pgna.length > 50) {
                alert("❌ Nama pengguna mesti antara 3 hingga 50 aksara.");
                event.preventDefault();
                return;
            }

            // Phone number length + pattern check
            const phonePattern = /^[0-9\- ]+$/;
            if (no_tel.length < 3 || no_tel.length > 15) {
                alert("❌ Nombor telefon mesti antara 3 hingga 15 aksara.");
                event.preventDefault();
                return;
            }
            if (!phonePattern.test(no_tel)) {
                alert("❌ Nombor telefon hanya boleh mengandungi angka, dash (-), dan ruang.");
                event.preventDefault();
                return;
            }

            // Password length check
            if (pwd.length < 8 || pwd.length > 25) {
                alert("❌ Kata laluan mesti antara 8 hingga 25 aksara.");
                event.preventDefault();
                return;
            }
        });
    </script>

</body>
</html>
