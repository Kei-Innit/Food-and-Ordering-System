<?php
session_start();
include 'db_connection.php'; // Ensure database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_menu = $_POST['nama_menu'];
    $harga = $_POST['harga'];
    $category_name = $_POST['category'];
    $desc_menu = $_POST['desc_menu']; 


    // Category mapping
    $category_map = [
        "Hot Offer" => 1,
        "Tummy Filling" => 2,
        "Multiracial Dish" => 3,
        "Ala Carte" => 4,
        "Western" => 5,
        "Beverage" => 6
    ];
    $id_cat = $category_map[$category_name] ?? null;

    // Handle image upload
    $target_dir = "img/";
    $image_file = $_FILES['imej_url'];
    $image_name = basename($image_file['name']);
    $target_file = $target_dir . $image_name;
    $image_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Allowed image formats
    $allowed_types = ['jpg', 'jpeg', 'png'];
    if (!in_array($image_type, $allowed_types)) {
        die("Invalid file type. Only JPG, JPEG, and PNG are allowed.");
    }

    // Resize and save image
    list($width, $height) = getimagesize($image_file['tmp_name']);
    $new_width = 800;
    $new_height = 800;
    $image_resized = imagecreatetruecolor($new_width, $new_height);
    
    if ($image_type == 'jpg' || $image_type == 'jpeg') {
        $source = imagecreatefromjpeg($image_file['tmp_name']);
    } else {
        $source = imagecreatefrompng($image_file['tmp_name']);
    }
    
    imagecopyresampled($image_resized, $source, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
    
    if ($image_type == 'jpg' || $image_type == 'jpeg') {
        imagejpeg($image_resized, $target_file);
    } else {
        imagepng($image_resized, $target_file);
    }

    imagedestroy($source);
    imagedestroy($image_resized);


    $image_db_path = "/ketamterbang/img/" . $image_name;

    
    // Save data to database
    $query = "INSERT INTO menu (nama_menu, harga, imej_url, id_cat, desc_menu) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sdsis", $nama_menu, $harga, $image_db_path, $id_cat, $desc_menu);
    
    if ($stmt->execute()) {
        echo '<script>alert("✅ Menu baharu telah ditambahkan!"); window.location.href = "addmenu.html";</script>';
    } else {
        echo '<script>alert("❌ Gagal menambah menu"); window.location.href = "addmenu.html";</script>';
    }
}
?>
