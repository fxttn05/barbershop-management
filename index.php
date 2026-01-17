<?php 
    session_start();
    include 'connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barbershop</title>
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
                <li><a href="/barbershop/" class="active">Home</a></li>
                <li><a href="produk.php">Booking</a></li>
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

    <section class="hero">
           <div class="hero-left">
               <img src="assets/cover.jpg" alt="Cover">
           </div>
           <div class="hero-right">
               <h1>THE LUXURIOUS BARBERSHOP IN INDONESIA</h1>
               <p>
                   tempat cukur rambut mewah terbesar di Indonesia.
                   Barbershop telah berkembang menjadi 100 cabang di 
                   Jabodetabek, Karawang, Bandung, Surabaya, Medan dan Karawang.
               </p>
           </div>
    </section>

    <div class="layanan">
        <div class="premium">
            <h2>20+ LAYANAN PREMIUM</h2>
            <p>
                Nikmati pengalaman perawatan premium kami untuk gaya dan 
                kepercayaan diri Anda.
            </p>
        </div>

        <div class="layanan-card">
            <div class="card">
                <img src="assets/korean_perm.jpg" class="card-img" alt="Korean Perm">
    
                <div class="card-content">
                    <h3>Korean Perm</h3>
                    <p>
                        Membuat rambut Anda bergelombang di bagian depan dan atas rambut.
                        Juga membuat rambut Anda terlihat lebih bervolume
                    </p>
                </div>
            </div>
        </div>
    </div>

    <section class="bookingSkrg">
        <h2>BOOKING SEKARANG</h2>
        <button class="btn-book">Klik disini</button>
    </section>

    <footer>
        <div class="container">
            <small>Copyright &copy; 2025 </small>
        </div>
    </footer>
</body>
</html>