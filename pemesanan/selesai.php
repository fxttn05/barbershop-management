<?php
session_start();
include "../connection.php";

if (!isset($_GET['id_pemesanan'])) {
    echo "ID tidak ditemukan";
    exit;
}

$id = intval($_GET['id_pemesanan']);

mysqli_query($conn, "UPDATE pemesanan SET status = 0 WHERE id_pemesanan = $id");

// Redirect balik ke pemesanan admin
echo "<script>
        alert('Pesanan berhasil diselesaikan.');
        href='pemesanan.php';
      </script>";