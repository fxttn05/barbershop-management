<?php
$host = "localhost";
$user = "root";
$pass = "fattan";
$db   = "db_haircut";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>