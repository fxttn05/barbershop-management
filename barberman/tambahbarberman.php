<?php
include "../connection.php";

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $sp = $_POST['spesialisasi'];
    $status = $_POST['status'];

    mysqli_query($conn, "INSERT INTO barberman (nama, spesialisasi, status) VALUES ( '$nama', '$sp', '$status')");
    header("Location: barberman.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Karyawan | Barbershop</title>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
</head>
<body?>
    <header>
        <div class="container">
            <h1><a href="dashboard.php">Barbershop</a></h1>
            <ul>
                <li><a href="../dashboard.php">Dashboard</a></li>
                <li><a href="../profil.php">Profil</a></li>
                <li><a href="barberman.php" class="active">Data Karyawan</a></li>
                <li><a href="../layanan/layanan.php">Data Layanan</a></li>
                <li><a href="../pemesanan/pemesanan.php">Data Pesanan</a></li>
                <li><a href="../user/user.php">Data User</a></li>
                <li><a href="../keluar.php">Keluar</a></li>
            </ul>
        </div>
    </header>

    <div class="section">
        <div class="container">
            <h3>Data Karyawan</h3>
            <div class="box">
                <form method="POST">
                    Nama: <input type="text" name="nama" class="input-control">
                    Spesialisasi: <input type="text" name="spesialisasi" class="input-control">

                    Status:
                    <select name="status" class="input-control">
                        <option value="hadir">Hadir</option>
                        <option value="tidak hadir">Tidak Hadir</option>
                    </select>

                    <button name="simpan" class="btn">Simpan</button>
                    <button class="btn"><a href="barberman.php">Kembali</a></button>
                </form>
            </div>
        </div>
    </div>
    <footer>
        <div class="container">
            <small>Copyright &copy; 2025</small>
        </div>
    </footer>
</body>
</html>