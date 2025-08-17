<?php
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $menu_id = intval($_POST['id_menu']);
    $nama_menu = $_POST['nama_menu'];
    $harga = $_POST['harga'];
    $desc_menu = $_POST['desc_menu'];
    $id_cat = $_POST['id_cat'];

    $image_db_path = ""; // ✅ Initialize empty image path

    // Check if a new image was uploaded
    if (!empty($_FILES['menuImage']['name'])) {
        $target_dir = "img/";
        $image_file = $_FILES['menuImage'];
        $image_name = basename($image_file['name']);
        $target_file = $target_dir . $image_name;
        $image_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Allowed image formats
        $allowed_types = ['jpg', 'jpeg', 'png'];
        if (!in_array($image_type, $allowed_types)) {
            die(json_encode(["success" => false, "message" => "Invalid file type. Only JPG, JPEG, and PNG allowed."]));
        }

        // Check if the image already exists in `img/`
        if (file_exists($target_file)) {
            // If the image already exists, delete it
            unlink($target_file);
        }

        // Resize image to 800x800
        list($width, $height) = getimagesize($image_file['tmp_name']);
        $new_width = 800;
        $new_height = 800;
        $image_resized = imagecreatetruecolor($new_width, $new_height);
        imagealphablending($image_resized, false);
        imagesavealpha($image_resized, true);
        $transparent = imagecolorallocatealpha($image_resized, 0, 0, 0, 127);
        imagefill($image_resized, 0, 0, $transparent);
        imagecolortransparent($image_resized, $transparent);

        if ($image_type == 'jpg' || $image_type == 'jpeg') {
            $source = imagecreatefromjpeg($image_file['tmp_name']);
            imagecopyresampled($image_resized, $source, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
            imagepng($image_resized, $target_file);
        } else {
            $source = imagecreatefrompng($image_file['tmp_name']);
            imagecopyresampled($image_resized, $source, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
            imagepng($image_resized, $target_file);
        }

        imagedestroy($source);
        imagedestroy($image_resized);


        $image_db_path = "/ketamterbang/img" . $image_name; // Set image path for database
    }

    // Determine SQL Query Based on Image Change
    if (!empty($image_db_path)) {
        $query = "UPDATE menu SET nama_menu = ?, harga = ?, desc_menu = ?, imej_url = ?, id_cat = ? WHERE id_menu = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sdssii", $nama_menu, $harga, $desc_menu, $image_db_path, $id_cat, $menu_id);
    } else {
        $query = "UPDATE menu SET nama_menu = ?, harga = ?, desc_menu = ?, id_cat = ? WHERE id_menu = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sdsii", $nama_menu, $harga, $desc_menu, $id_cat, $menu_id);
    }

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "✅ Menu telah dikemaskinikan"]);
    } else {
        echo json_encode(["success" => false, "message" => "❌ Gagal untuk mengemaskini menu"]);
    }

    $stmt->close();
    $conn->close();
}
?>
