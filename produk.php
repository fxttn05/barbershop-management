<?php 
    session_start();
    include 'connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barbershop | Booking</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="/barbershop/">Barbershop</a></h1>
            <ul>
                <li><a href="/barbershop/">Home</a></li>
                <li><a href="produk.php" class="active">Booking</a></li>
                <li><a href="FAQ.php">FAQ</a></li>
                <?php if (!isset($_SESSION['id_user'])){ ?>
                    <li><a href="login.php">Login</a></li>
                <?php } else { ?>
                    <li><a href="pesanansaya.php">Pesanan Saya</a></li>
                    <li><a href="keluar.php">keluar</a></li>
                <?php } ?>
            </ul>
        </div>
    </header>
    
    <div class="section2">
        <div class="produk">
            <h2>Layanan Kami</h2>
            <div class="kumpulan-produk">
                <?php
                $q = mysqli_query($conn, "SELECT * FROM layanan WHERE status = 1");
                while ($d = mysqli_fetch_assoc($q)) {
                ?>
                    <div class="produk-card">
                        <div class="produk-img">
                            <img src="./layanan/gambar/<?php echo $d['gambar']?>" alt="Gambar Layanan">
                        </div>
                        <h2 class="nama"><?php echo $d['nama']?></h2>
                        <p class="desc"><?php echo $d['deskripsi']?></p>
                        <p class="harga">Rp <?php echo number_format($d['harga'], 0, ',', '.')?></p>
                        <button class="btn" onclick="location.href='pemesanan.php?id_layanan=<?php echo $d['id_layanan']?>'">
                            Pesan Sekarang
                        </button>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <small>Copyright &copy; 2025 </small>
        </div>
    </footer>
</body>
</html>