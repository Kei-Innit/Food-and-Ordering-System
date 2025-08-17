<?php
include_once 'db_connection.php'; // ✅ Include your database connection

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["batch_file"])) {
    $file = $_FILES["batch_file"]["tmp_name"];

    if (!file_exists($file)) {
        die("<div style='color:red;'>❌ Ralat: Fail tidak dimuat naik.</div>");
    }

    $handle = fopen($file, "r"); // Open the file for reading
    if (!$handle) {
        die("<div style='color:red;'>❌ Ralat: Fail tidak dapat dibuka</div>");
    }

    $successCount = 0;
    $errorCount = 0;
    $errors = [];
    $importedMenus = [];

    while (($line = fgets($handle)) !== false) {
        $data = array_map('trim', explode('|', $line)); // Split by '|' and remove spaces

        //  Ensure the correct number of columns (5 expected)
        if (count($data) !== 5) {
            $errors[] = "⚠️ Format tidak sah: $line";
            $errorCount++;
            continue;
        }

        list($nama_menu, $harga, $imej_url, $id_cat, $desc_menu) = $data;

        //  Basic validation
        if (!is_numeric($harga) || !is_numeric($id_cat) || empty($nama_menu) || empty($desc_menu)) {
            $errors[] = "⚠️ Data tidak sah: $line";
            $errorCount++;
            continue;
        }

        //  Check if image exists in 'img/' folder
        if (!file_exists("img/$imej_url") || empty($imej_url)) {
            $errors[] = "⚠️ Imej tidak dijumpai '$imej_url' bagi menu: $nama_menu. Menu ditambah tanpa imej";
            $errorCount++;
            $imej_url = NULL; // Store NULL if no image
        }

        //  Insert into database
        $stmt = $conn->prepare("INSERT INTO menu (nama_menu, harga, imej_url, id_cat, desc_menu) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdsss", $nama_menu, $harga, $imej_url, $id_cat, $desc_menu);

        if ($stmt->execute()) {
            $successCount++;
            $importedMenus[] = $nama_menu;
        } else {
            $errors[] = "❌ Database gagal memasukkan: $nama_menu";
            $errorCount++;
        }
    }

    fclose($handle); // Close the file
    $conn->close(); // Close DB connection

    // ✅ Show results
    echo "<div style='max-width:600px;margin:40px auto;font-family:sans-serif;padding:24px;border-radius:12px;background:#fff;box-shadow:0 2px 8px #eee;text-align:center;'>";
    if ($successCount > 0) {
        echo "<h2 style='color:green;'>✅ Berjaya tambah $successCount menu baharu!</h2>";
        if (!empty($importedMenus)) {
            echo "<div style='margin:16px 0;'><strong>Menu yang berjaya diimport:</strong><ul style='list-style:disc inside;text-align:left;'>";
            foreach ($importedMenus as $menuName) {
                echo "<li>$menuName</li>";
            }
            echo "</ul></div>";
        }
    } else {
        echo "❌ Gagal menambah menu baharu.<br>";
    }


    echo "<div style='margin:16px 0;'><strong>Ralat:</strong> $errorCount ralat</div>";
    if (!empty($errors)) {
        echo "<div style='background:#ffeaea;color:#b30000;padding:10px 16px;border-radius:8px;text-align:left;'><pre style='white-space:pre-wrap;margin:0;'>" . implode("\n", $errors) . "</pre></div>";
    }

    echo "<div style='margin-top:32px;'>
            <a href='menufood.php' style='display:inline-block;padding:10px 24px;background:#ff5157;color:#fff;border-radius:8px;text-decoration:none;font-weight:bold;font-size:16px;'>Kembali ke Menu</a>
          </div>";
    echo "</div>";
} else {
    die("<div style='color:red;'>❌ Ralat: Permintaan tidak sah.</div>");
}
// Background styling
echo "<body style='
    max-width:600px;
    margin:40px auto;
    font-family:sans-serif;
    padding:24px;
    border-radius:12px;
    background:rgba(255,81,87,0.13); /* Soft #ff5157 background */
    box-shadow:0 2px 8px #eee;
    text-align:center;
'>";

?>
