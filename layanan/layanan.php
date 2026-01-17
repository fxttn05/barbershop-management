<?php
session_start();
include "../connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Layanan | Barbershop</title>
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
            <h3>Data Layanan</h3>
            <div class="box">
                <a href="tambahlayanan.php" class="btn">Tambah Layanan</a><br><br>

                <table border="1" cellpadding="10" class="tabel-data-produk">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Durasi</th>
                    <th>Harga</th>
                    <th>Deskripsi</th>
                    <th>Gambar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

                <?php
                $q = mysqli_query($conn, "SELECT * FROM layanan");
                while ($d = mysqli_fetch_assoc($q)) {
                ?>
                <tr>
                    <td><?php echo $d['id_layanan'] ?></td>
                    <td width="10%"><?php echo $d['nama'] ?></td>
                    <td><?php echo $d['durasi'] ?></td>
                    <td><?php echo $d['harga'] ?></td>
                    <td width="30%"><?php echo $d['deskripsi'] ?></td>
                    <td><img src="gambar/<?php echo $d['gambar'] ?>" width="200"></td>
                    <td><?php echo $d['status'] == 1 ? "Aktif" : "Tidak Aktif" ?></td>
                    <td width="15%">
                        <a href="ubahlayanan.php?id=<?php echo $d['id_layanan'] ?>" class="btn2">Edit</a>
                        <a href="hapuslayanan.php?id=<?php echo $d['id_layanan'] ?>" onclick="return confirm('Hapus layanan <?php echo $d['nama'] ?>?')" class="btn2">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
                </table>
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