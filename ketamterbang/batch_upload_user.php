<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["batch_file"])) {
    $file = $_FILES["batch_file"]["tmp_name"];

    if (!file_exists($file)) {
        die("<div class='status-message error'>❌ Ralat: Fail tidak dimuat naik</div>");
    }

    $handle = fopen($file, "r");
    if (!$handle) {
        die("<div class='status-message error'>❌ Ralat: Fail tidak dapat dibuka</div>");
    }

    $successCount = 0;
    $errorCount = 0;
    $errors = [];

    while (($line = fgets($handle)) !== false) {
        $data = array_map('trim', explode('|', $line));

        if (count($data) !== 4) {
            $errors[] = "⚠️ Format tidak sah: $line";
            $errorCount++;
            continue;
        }

        list($nama_pgna, $no_tel, $pwd, $jenis_pgna) = $data;

        if (empty($nama_pgna) || empty($no_tel) || empty($pwd) || empty($jenis_pgna)) {
            $errors[] = "⚠️ Tiada data: $line";
            $errorCount++;
            continue;
        }

        if (!in_array(strtolower($jenis_pgna), ['admin', 'pelanggan'])) {
            $errors[] = "⚠️ Pengguna tidak sah: $jenis_pgna";
            $errorCount++;
            continue;
        }

        $stmt = $conn->prepare("INSERT INTO pengguna (nama_pgna, no_tel, pwd, jenis_pgna, wallet_balance) VALUES (?, ?, ?, ?, 0.00)");
        $stmt->bind_param("ssss", $nama_pgna, $no_tel, $pwd, $jenis_pgna);

        if ($stmt->execute()) {
            $id_pgna = $stmt->insert_id;
            $wallet_id = "W_" . $id_pgna;

            $walletStmt = $conn->prepare("UPDATE pengguna SET wallet_id = ? WHERE id_pgna = ?");
            $walletStmt->bind_param("si", $wallet_id, $id_pgna);
            $walletStmt->execute();

            $successCount++;
        } else {
            $errors[] = "❌ DB Error: $nama_pgna";
            $errorCount++;
        }
    }

    fclose($handle);
    $conn->close();

    $successMessage = ($successCount > 0) ? "✅ Berjaya menambah $successCount pengguna." : "";
    $failedMessage = ($successCount === 0) ? "❌ Penambahan pengguna gagal." : "";
    $errorMessage = ($errorCount > 0) ? "⚠️ Gagal menambah pengguna: $errorCount ralat\n" . implode("\n", $errors) : "";

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Batch Upload Pengguna - Admin</title>
    <link rel="stylesheet" href="register_user_adm.css">
</head>
<body>
    <header class="full-width">
        <div class="header-box">
            <a href="./accmanage.php">
                <div class="logo">Restoran Ketam Udara - Admin Panel</div>
            </a>
        </div>
    </header>

    <div class="register-container">
        <div class="register-header">
            <i class="fa-solid fa-file-upload"></i> Batch Upload Pengguna
        </div>

        <form action="batch_upload_user.php" method="POST" enctype="multipart/form-data">
            <div class="input-group">
                <label for="batch-file">📂 Pilih Fail .txt</label>
                <input type="file" id="batch-file" name="batch_file" accept=".txt" required>
            </div>
            <p>📌 Format fail: <b>nama_pgna | no_tel | pwd | jenis_pgna</b></p>
            <p>📌 nama_pgna: <b>Sekurang-kurangnya 3 aksara</b></p>
            <p>📌 no_tel: <b>Sekurang-kurangnya 3 nombor</b></p>
            <p>📌 pwd: <b>Sekurang-kurangnya 8 aksara</b></p>
            <p>📌 jenis_pgna: <b>'admin' atau 'pelanggan' sahaja</b></p>
            <button type="submit" class="register-btn">Tambah Batch</button>
        </form>
        <p class="footer">© Hak Cipta Wakdi Culinary Dominion</p>
    </div>



    <script>
        let successMessage = <?= json_encode($successMessage) ?>;
        let failedMessage = <?= json_encode($failedMessage) ?>;
        let errorMessage = <?= json_encode($errorMessage) ?>;

        if (successMessage) {
            alert(successMessage);
        }
        
        if (failedMessage) {
            alert(failedMessage);
        }

        if (errorMessage) {
            alert(errorMessage);
        }
    </script>

    
</body>
</html>
