<?php 
    session_start();
    include 'connection.php';

    // pastikan user login
    if (!isset($_SESSION['id_user'])) {
        header("Location: login.php");
        exit;
    }

    $id_user = $_SESSION['id_user'];
    $q = mysqli_query($conn, "SELECT * FROM user WHERE id_user='$id_user'");
    $data = mysqli_fetch_assoc($q);
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil | Barbershop</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="dashboard.php">Barbershop</a></h1>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="profil.php" class="active">Profil</a></li>
                <li><a href="barberman/barberman.php">Data Karyawan</a></li>
                <li><a href="layanan/layanan.php">Data Layanan</a></li>
                <li><a href="pemesanan/pemesanan.php">Data Pesanan</a></li>
                <li><a href="user/user.php">Data User</a></li>
                <li><a href="keluar.php">Keluar</a></li>
            </ul>
        </div>
    </header>

    <div class="section">
        <div class="container">
            <h3>Profil</h3>
            <div class="box">
                <form action="" method="POST">
                    Username <input type="text" name="nama" placeholder="username" class="input-control" required value="<?php echo $data['nama']; ?>">
                    Email <input type="email" name="email" placeholder="email" class="input-control" required value="<?php echo $data['email']; ?>">
                    Nomor Handphone <input type="text" name="no_hp" placeholder="nomor hp" class="input-control" required value="<?php echo $data['no_hp']; ?>">
                    Alamat <textarea name="alamat" placeholder="alamat lengkap" class="input-control" required><?php echo $data['alamat']; ?></textarea>
                    <button type="submit" name="update_profil" class="btn">Simpan Perubahan</button>
                </form>
                <?php
                    $notif = "";
                    if (isset($_POST['update_profil'])) {
                        $nama = $_POST['nama'];
                        $email = $_POST['email'];
                        $no_hp = $_POST['no_hp'];
                        $alamat = $_POST['alamat'];
                    
                        mysqli_query($conn, "
                            UPDATE user SET 
                                nama='$nama',
                                email='$email',
                                no_hp='$no_hp',
                                alamat='$alamat'
                            WHERE id_user='$id_user'
                        ");
                    
                        $_SESSION['nama'] = $nama;
                        $notif = "Profil berhasil diperbarui.";
                    
                        $q = mysqli_query($conn, "SELECT * FROM user WHERE id_user='$id_user'");
                        $data = mysqli_fetch_assoc($q);
                    }
                ?>
            </div>

            <h3>Ubah password</h3>
            <div class="box">
                <form action="" method="POST">
                    <input type="password" name="password_lama" placeholder="Masukkan password lama" class="input-control" required>
                    <input type="password" name="password_baru" placeholder="Masukkan password baru" class="input-control" required>
                    <input type="password" name="password_konfirmasi" placeholder="Konfirmasi password baru" class="input-control" required>
                    <button type="submit" name="update_password" class="btn">Ubah Password</button>
                </form>
                <?php
                    if (isset($_POST['update_password'])) {
                        $password_lama = $_POST['password_lama'];
                        $password_baru = $_POST['password_baru'];
                        $password_konfirmasi = $_POST['password_konfirmasi'];

                        // ambil password asli
                        $cek = mysqli_query($conn, "SELECT password FROM user WHERE id_user='$id_user'");
                        $row = mysqli_fetch_assoc($cek);

                        // cek password lama
                        if (!password_verify($password_lama, $row['password'])) {
                            $notif = "Password lama salah!";
                        }
                        // cek konfirmasi
                        else if ($password_baru != $password_konfirmasi) {
                            $notif = "Konfirmasi password tidak sama!";
                        }
                        else {
                            $hash = password_hash($password_baru, PASSWORD_DEFAULT);

                            mysqli_query($conn, "UPDATE user SET password='$hash' WHERE id_user='$id_user'");

                            $notif = "Password berhasil diperbarui.";
                        }
                    }
                ?>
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