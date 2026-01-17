<?php
session_start();
include "../connection.php";
$id_login = $_SESSION['id_user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User | Barbershop</title>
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
                <li><a href="user.php" class="active">Data User</a></li>
                <li><a href="../keluar.php">Keluar</a></li>
            </ul>
        </div>
    </header>

    <div class="section">
        <div class="container">
            <h3>Data User</h3>
            <div class="box">
                <a href="tambahuser.php" class="btn">Tambah User</a><br><br>

                <table border="1" cellpadding="10" class="tabel-data-produk">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>No HP</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Alamat</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>

                <?php
                $q = mysqli_query($conn, "SELECT * FROM user");
                while ($d = mysqli_fetch_assoc($q)) {
                ?>
                <tr>
                    <td><?php echo $d['id_user'] ?></td>
                    <td><?php echo $d['nama'] ?></td>
                    <td><?php echo $d['no_hp'] ?></td>
                    <td><?php echo $d['email'] ?></td>
                    <td><?php echo $d['password'] ?></td>
                    <td><?php echo $d['alamat'] ?></td>
                    <td><?php echo $d['isadmin']==1?"Admin":"Pelanggan" ?></td>
                    <td width="15%">
                        <a href="ubahuser.php?id=<?php echo $d['id_user'] ?>" class="btn2">Edit</a>
                        <?php if ($d['id_user'] != $id_login) { ?>
                            <a href="hapususer.php?id=<?php echo $d['id_user'] ?>" onclick="return confirm('Hapus user <?php $d['nama'] ?>?')" class="btn2">Hapus</a>
                        <?php } ?>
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