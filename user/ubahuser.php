<?php
include "../connection.php";
$id = $_GET['id'];

$q = mysqli_query($conn, "SELECT * FROM user WHERE id_user=$id");
$d = mysqli_fetch_assoc($q);

if (isset($_POST['edit'])) {
    $nama = $_POST['nama'];
    $hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $alamat = $_POST['alamat'];
    $isadmin = $_POST['isadmin'];

    mysqli_query($conn, "UPDATE user SET
        nama='$nama', no_hp='$hp', email='$email', 
        password='$pass', alamat='$alamat', isadmin='$isadmin'
        WHERE id_user=$id");

    header("Location: user.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data User | Barbershop</title>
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
            <h3>Ubah Data User</h3>
            <div class="box">
                <form method="POST">
                    Nama <input type="text" name="nama" value="<?php echo $d['nama'] ?>"class="input-control">
                    No HP <input type="text" name="no_hp" value="<?php echo $d['no_hp'] ?>"class="input-control">
                    Email <input type="text" name="email" value="<?php echo $d['email'] ?>"class="input-control">
                    Password <input type="text" name="password" value="<?php echo $d['password'] ?>"class="input-control">
                    Alamat <textarea name="alamat" class="input-control"><?php echo $d['alamat'] ?></textarea>
                    Role
                    <select name="isadmin" class="input-control">
                        <option value="1" <?php echo $d['isadmin']==1?"selected":"" ?>>Admin</option>
                        <option value="0" <?php echo $d['isadmin']==0?"selected":"" ?>>Bukan Admin</option>
                    </select>
                
                    <button name="edit" class="btn">Simpan Perubahan</button>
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