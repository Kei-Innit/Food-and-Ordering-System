<?php
session_start();
include_once 'db_connection.php';

if (!isset($_SESSION['id_pgna'])) {
    die(json_encode(["error" => "User not logged in."]));
}

$id_pgna = $_SESSION['id_pgna'];
$jenis_pgna = $_SESSION['jenis_pgna']; // "admin" or "pelanggan"

// Fetch orders based on user type
if ($jenis_pgna === "admin") {
    $sql = "SELECT r.id_pesan, r.tarikh, r.status, r.id_pgna, u.nama_pgna, m.nama_menu, p.bilangan, p.harga_akhir, r.jenis_pesan, r.no_meja
            FROM rujukan_pesanan r
            JOIN pesanan p ON r.id_pesan = p.id_pesan
            JOIN menu m ON p.id_menu = m.id_menu
            JOIN pengguna u ON r.id_pgna = u.id_pgna
            ORDER BY r.tarikh DESC";
    $stmt = $conn->prepare($sql);
} else {
    $sql = "SELECT r.id_pesan, r.tarikh, r.status, r.id_pgna, u.nama_pgna, m.nama_menu, p.bilangan, p.harga_akhir, r.jenis_pesan, r.no_meja
            FROM rujukan_pesanan r
            JOIN pesanan p ON r.id_pesan = p.id_pesan
            JOIN menu m ON p.id_menu = m.id_menu
            JOIN pengguna u ON r.id_pgna = u.id_pgna
            WHERE r.id_pgna = ?
            ORDER BY r.tarikh DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_pgna);
}

$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while ($row = $result->fetch_assoc()) {
    $id_pesan = $row['id_pesan'];
    if (!isset($orders[$id_pesan])) {
        $orders[$id_pesan] = [
            "id_pesan" => $id_pesan,
            "tarikh" => $row['tarikh'],
            "status" => $row['status'],
            "id_pgna" => $row['id_pgna'],
            "nama_pgna" => $row['nama_pgna'],
            "jenis_pesan" => $row['jenis_pesan'],
            "no_meja" => $row['no_meja'],
            "menu_items" => [],
            "total_price" => 0,
            "is_admin" => ($jenis_pgna === "admin"),
            "show_admin_buttons" => ($jenis_pgna === "admin" && $row['status'] === 'pending')
        ];
    }
    
    $orders[$id_pesan]["menu_items"][] = $row["nama_menu"] . " x" . $row["bilangan"];
    $orders[$id_pesan]["total_price"] += $row["harga_akhir"];
}

$stmt->close();
$conn->close();

echo json_encode(array_values($orders));
?>
