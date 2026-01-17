<?php
include "../connection.php";
$id = $_GET['id'];

$q = mysqli_query($conn, "SELECT * FROM barberman WHERE id_barberman=$id");
$d = mysqli_fetch_assoc($q);

if (isset($_POST['edit'])) {
    $nama = $_POST['nama'];
    $sp = $_POST['spesialisasi'];
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE barberman SET 
        nama='$nama', spesialisasi='$sp', status='$status'
        WHERE id_barberman=$id");

    header("Location: barberman.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data Karyawan | Barbershop</title>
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
            <h3>Ubah Data Karyawan</h3>
            <div class="box">
                <form method="POST">
                    Nama: <input type="text" name="nama" value="<?php echo $d['nama'] ?>" class="input-control">
                    Spesialisasi: <input type="text" name="spesialisasi" value="<?php echo $d['spesialisasi'] ?>" class="input-control">

                    Status:
                    <select name="status" class="input-control">
                        <option value="hadir" <?php echo $d['status']=="hadir"?"selected":"" ?>>Hadir</option>
                        <option value="tidak hadir" <?php echo $d['status']=="tidak hadir"?"selected":"" ?>>Tidak Hadir</option>
                    </select>

                    <button name="edit" class="btn">Simpan</button>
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