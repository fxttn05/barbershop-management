<?php
include "../connection.php";

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $durasi = $_POST['durasi'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $status = $_POST['status'];

    // tampung data gambar dan di ubah namanya
    $filename   = $_FILES['gambar']['name'];
    $tmp_name   = $_FILES['gambar']['tmp_name'];
    $tipe1      = explode('.', $filename);
    $tipe2      = strtolower(end($tipe1));
    $newname    = 'layanan_'.date('dmY_His').'.'.$tipe2; //contoh keluaran nama baru gambarnya : layanan_07072025_155924
    // validasi tipe file
    $tipe_file  = array('jpg', 'jpeg', 'png', 'webp', 'gif');
    if(!in_array($tipe2, $tipe_file)){
        echo '<script>alert("FORMAT GAMBAR TIDAK DIIZINKAN, COBA LAGI YANG LAIN!")</script>';
    } else {
        move_uploaded_file($tmp_name, 'gambar/'.$newname);
    }

    mysqli_query($conn, "INSERT INTO layanan (nama, durasi, harga, deskripsi, gambar, status) VALUES(
        '$nama',
        '$durasi',
        '$harga',
        '$deskripsi',
        '$newname',
        '$status'
    )");

    header("Location: layanan.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Layanan | Barbershop</title>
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
                <li><a href="layanan.php" class="active">Data Layanan</a></li>
                <li><a href="../pemesanan/pemesanan.php">Data Pesanan</a></li>
                <li><a href="../user/user.php">Data User</a></li>
                <li><a href="../keluar.php">Keluar</a></li>
            </ul>
        </div>
    </header>

    <div class="section">
        <div class="container">
            <h3>Tambah Data Layanan</h3>
            <div class="box">
                <form method="POST" enctype="multipart/form-data">
                    Nama <input type="text" name="nama" class="input-control">
                    Durasi (Menit) <input type="number" name="durasi" class="input-control">
                    Harga <input type="number" name="harga" class="input-control">
                    Deskripsi<br>
                    <textarea name="deskripsi" rows="4" cols="40" class="input-control"></textarea>

                    Gambar
                    <label for="gambar" class="custom-file-wrapper">
                        <span class="custom-file-label">Masukkan file gambar (jpg, jpeg, png, webp)</span>
                        <input type="file" id="gambar" name="gambar" class="input-control-file" accept=".jpg,.jpeg,.png,.webp" required>
                    </label>

                    Status
                    <select name="status" class="input-control">
                        <option value="1">Aktif</option>
                        <option value="0">Tidak Aktif</option>
                    </select>

                    <button name="simpan" class="btn">Simpan</button>
                    <button class="btn"><a href="layanan.php">Kembali</a></button>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <small>Copyright &copy; 2025 - Kelompok 4</small>
        </div>
    </footer>

    <script>
        const inputFile = document.getElementById('gambar');
        const label = document.querySelector('.custom-file-label');
        const wrapper = document.querySelector('.custom-file-wrapper');

        inputFile.addEventListener('change', function () {
            if (inputFile.files.length > 0) {
                label.textContent = inputFile.files[0].name;
                wrapper.classList.add('active');
            } else {
                label.textContent = "Masukkan File gambar (jpg, jpeg, png, webp)";
                wrapper.classList.remove('active');
            }
        });
    </script>
</body>
</html>