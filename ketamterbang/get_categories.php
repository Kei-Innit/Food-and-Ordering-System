<?php
include 'db_connection.php';

$categories = [
    1 => "🔥 Tawaran Hebat",
    2 => "🍛 Makanan Berat",
    3 => "🥢 Masakan Serantau",
    4 => "🍽️ Menu Ala Carte",
    5 => "🥩 Masakan Barat",
    6 => "🍹 Minuman"
];

$query = "SELECT id_cat FROM kategori";
$stmt = $conn->prepare($query);
$stmt->execute();
$result = $stmt->get_result();

$categoryList = array();
while ($row = $result->fetch_assoc()) {
    $categoryList[] = array(
        'id_cat' => $row['id_cat'],
        'nama_cat' => isset($categories[$row['id_cat']]) ? $categories[$row['id_cat']] : $row['nama_cat']
    );
}

echo json_encode($categoryList);

$stmt->close();
$conn->close();
?>