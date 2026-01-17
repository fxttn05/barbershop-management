<?php 
    include 'connection.php';
    session_start();
    if ($_SESSION['isadmin'] != 1) {
        header("Location: login.php");
        exit();
    }
    $nama = $_SESSION['nama'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Barbershop</title>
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
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="profil.php">Profil</a></li>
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
            <h3>Dashboard</h3>
            <div class="box">
                <h4>Selamat Datang <?php echo $nama; ?> di Barbershop</h4>
                    <div style="display: flex;">
                        <div>
                            <a href="layanan/layanan.php">
                                <div style="width:200px;padding:20px;background:#ddd;margin:25px 25px 0 0">Layanan</div>
                            </a>
                            <a href="barberman/barberman.php">
                                <div style="width:200px;padding:20px;background:#ddd;margin:25px 25px 0 0">Barberman</div>
                            </a>
                        </div>
                        <div>
                            <a href="pemesanan/pemesanan.php">
                                <div style="width:200px;padding:20px;background:#ddd;margin:25px 25px 0 0">Pemesanan</div>
                            </a>
                            <a href="user/user.php">
                                <div style="width:200px;padding:20px;background:#ddd;margin:25px 25px 0 0">User</div>
                            </a>
                        </div>
                    </div>
                    

                    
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