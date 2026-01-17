<?php
include 'connection.php';

$id_pemesanan  = $_GET['id_pemesanan'];
$id_pembayaran = $_GET['id_pembayaran'];

mysqli_query($conn, "
    UPDATE pembayaran 
    SET status = 1
    WHERE id_pembayaran = '$id_pembayaran'
");

mysqli_query($conn, "
    UPDATE pemesanan 
    SET status = 0
    WHERE id_pemesanan = '$id_pemesanan'
");

header("Location: pesanansaya.php?berhasil=1");
exit();
?>