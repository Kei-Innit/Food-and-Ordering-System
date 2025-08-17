<?php
include_once 'db_connection.php';

$id_pesan = $_GET['id_pesan']; // Get order ID from URL

// Fetch order details
$sql = "SELECT r.id_pesan, r.tarikh, r.status, r.footnote, r.jenis_pesan, r.no_meja, r.cara_bayar,
               p.id_menu, p.bilangan, p.harga_asal, p.harga_akhir, m.nama_menu
        FROM rujukan_pesanan r
        JOIN pesanan p ON r.id_pesan = p.id_pesan
        JOIN menu m ON p.id_menu = m.id_menu
        WHERE r.id_pesan = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_pesan);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rujukan Pesanan</title>
    <link rel="stylesheet" href="receipt.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <header class="full-width">
        <div class="header-box">
            <div class="logo">Restoran Ketam Udara</div>
        </div>
    </header>

    <div class="receipt-container">
        <h2 class="receipt-title">
            <i class="fa-solid fa-receipt"></i> 
            E-Resit
        </h2>
        <p class="resizable-text resizable-large"><strong>ID Pesan:</strong> <?= $order[0]['id_pesan'] ?></p>
        <p class="resizable-text resizable-large"><strong>Tarikh:</strong> <?= $order[0]['tarikh'] ?></p>
        <p class="resizable-text resizable-large"><strong>Jenis Pesanan:</strong> <?= ucfirst($order[0]['jenis_pesan']) ?></p>
        <?php if ($order[0]['jenis_pesan'] == "premis") { ?>
            <p class="resizable-text resizable-large"><strong>Nombor Meja:</strong> <?= $order[0]['no_meja'] ?></p>
        <?php } ?>
        <p class="resizable-text resizable-large"><strong>Cara Bayaran:</strong> <?= ucfirst($order[0]['cara_bayar']) ?></p>


        <h3>Senarai Pesanan:</h3>
        <table class="order-table">
            <thead>
                <tr>
                    <th>🍽️ Nama Hidangan</th>
                    <th>🔢 Bilangan</th>
                    <th>💲 Harga Asal</th>
                    <th>💰 Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php $total = 0; foreach ($order as $item) { $total += $item['harga_akhir']; ?>
                    <tr>
                        <td class="resizable-text resizable-large"><?= $item['nama_menu'] ?></td>
                        <td class="resizable-text resizable-large">x<?= $item['bilangan'] ?></td>
                        <td class="resizable-text resizable-large">RM<?= number_format($item['harga_asal'], 2) ?></td>
                        <td class="resizable-text resizable-large">RM<?= number_format($item['harga_akhir'], 2) ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <p class="total-price"><strong>Jumlah Akhir:</strong> RM<?= number_format($total, 2) ?></p>

        <?php if (!empty($order[0]['footnote'])) { ?>
            <p class="footnote resizable-text resizable-small"><strong>📝 Nota Kaki:</strong> <?= htmlspecialchars($order[0]['footnote']) ?></p>
        <?php } ?>

        <!-- Back & Print Buttons -->
        <div class="receipt-buttons">
            <button onclick="window.location.href='history.php'">
                <i class="fa-solid fa-circle-arrow-left"></i>
                Kembali
            </button>
            
            <button onclick="window.print()">
                <i class="fa-solid fa-print"></i>
                Cetak
            </button>
        </div>

        <!-- Footer -->
        <p class="footer">© Hak Cipta Wakdi Culinary Dominion</p>
    </div>



    <script>
        function printReceipt() {
            let receipt = document.getElementById("receipt-container").cloneNode(true);
            let newWindow = window.open("", "_blank");
            newWindow.document.body.appendChild(receipt);
            newWindow.document.title = "E-Receipt";
            newWindow.print();
            newWindow.close();
        }

    </script>


    <?php include 'btn_ctrl.php'; ?>
</body>
</html>
