<?php
include "../connection.php";
$id = $_GET['id'];

$q = mysqli_query($conn, "SELECT gambar FROM layanan WHERE id_layanan=$id");
$d = mysqli_fetch_assoc($q);
$gambar = $d['gambar'];

if (file_exists("gambar/" . $gambar)) {
    unlink("gambar/" . $gambar);
}

mysqli_query($conn, "DELETE FROM layanan WHERE id_layanan=$id");
header("Location: layanan.php");
exit();