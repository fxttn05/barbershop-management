<?php
include "../connection.php";

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $alamat = $_POST['alamat'];
    $isadmin = $_POST['isadmin'];

    mysqli_query($conn, "INSERT INTO user (nama, no_hp, email, password, alamat, isadmin) VALUES ('$nama','$hp','$email','$pass','$alamat','$isadmin')");
    header("Location: user.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data User | Barbershop</title>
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
                <li><a href="../barberman/barberman.php">Data Karyawan</a></li>
                <li><a href="../layanan/layanan.php">Data Layanan</a></li>
                <li><a href="../pemesanan/pemesanan.php">Data Pesanan</a></li>
                <li><a href="user.php"  class="active">Data User</a></li>
                <li><a href="../keluar.php">Keluar</a></li>
            </ul>
        </div>
    </header>

    <div class="section">
        <div class="container">
            <h3>Tambah Data User</h3>
            <div class="box">
                <form method="POST">
                    Nama <input type="text" name="nama" class="input-control">
                    No HP <input type="text" name="no_hp" class="input-control">
                    Email <input type="text" name="email" class="input-control">
                    Password <input type="text" name="password" class="input-control">
                    Alamat <textarea name="alamat" class="input-control"></textarea>
                    Role
                    <select name="isadmin" class="input-control">
                        <option value="1">Admin</option>
                        <option value="0">Bukan Admin</option>
                    </select>

                    <button name="simpan" class="btn">Simpan</button>
                    <button class="btn"><a href="user.php">Kembali</a></button>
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