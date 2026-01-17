<?php 
session_start();
include 'connection.php';

// Cek apakah id pemesanan dikirim
if (!isset($_GET['id'])) {
    echo "ID pemesanan tidak ditemukan";
    exit;
}

$id_pemesanan = intval($_GET['id']);

// Ambil data pemesanan
$q = mysqli_query($conn, "SELECT * FROM pemesanan WHERE id_pemesanan = $id_pemesanan");
if (mysqli_num_rows($q) == 0) {
    echo "Data pemesanan tidak ditemukan";
    exit;
}
$p = mysqli_fetch_assoc($q);

// Ambil data layanan
$layanans = mysqli_query($conn, "SELECT nama, harga FROM layanan WHERE id_layanan = ".$p['id_layanan']);
$layanan = mysqli_fetch_assoc($layanans);

// Ambil data user
$users = mysqli_query($conn, "SELECT nama FROM user WHERE id_user = ".$p['id_user']);
$user = mysqli_fetch_assoc($users);

// Ambil data barberman
$barbers = mysqli_query($conn, "SELECT nama FROM barberman WHERE id_barberman = ".$p['id_barberman']);
$barber = mysqli_fetch_assoc($barbers);


// Jika form dikirim
if (isset($_POST['bayar'])) {

    $metode = $_POST['metode']; // CASH / QRIS
    $status = 0; // default

    // 1. INSERT pembayaran tanpa kode dulu
    $insert = mysqli_query($conn, "
        INSERT INTO pembayaran (id_pemesanan, metode, status, tanggal)
        VALUES ($id_pemesanan, '$metode', $status, CURDATE())
    ");

    if (!$insert) {
        die("Error Insert Pembayaran: " . mysqli_error($conn));
    }

    // 2. Ambil ID pembayaran terakhir
    $idBaru = mysqli_insert_id($conn);

    // 3. Generate kode pembayaran
    $kode = "BBS-0" . $idBaru . "-PYM";

    // 4. Update pembayaran dengan kode custom
    mysqli_query($conn, "
        UPDATE pembayaran 
        SET kode = '$kode' 
        WHERE id_pembayaran = $idBaru
    ");

    // 5. Update status pemesanan → 2 (sudah dibayar)
    mysqli_query($conn, "
        UPDATE pemesanan 
        SET status = 2 
        WHERE id_pemesanan = $id_pemesanan
    ");

    echo "<script>
            alert('Pembayaran berhasil!');
            window.location.href = 'pesanansaya.php';
          </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barbershop | bayar</title>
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
        <div class="pembayaran">
            <div class="card1">
                <h2>Detail Pemesanan</h2>
                <div class="info-box">
                    <p class="nama">Pemesan : <?php echo $user['nama']; ?></p>
                    <div class="row">
                        <p><?php echo $layanan['nama']; ?></p>
                        <p>Rp <?php echo number_format($layanan['harga'], 0, ',', '.'); ?></p>
                    </div>
                    <p class="barber"><?php echo $barber['nama']; ?></p>
                    
                    <hr>
                    <div class="row total">
                        <span>Total</span>
                        <span>Rp <?php echo number_format($layanan['harga'], 0, ',', '.'); ?></span>
                    </div>
                </div>
            </div>

            <div class="card2">
                <div class="card-header">
                    Pembayaran
                </div>

                <form method="POST">

                    <label class="pay-option">
                        <input type="radio" name="metode" value="QRIS" required>
                        QRIS
                    </label>

                    <label class="pay-option">
                        <input type="radio" name="metode" value="CASH" required>
                        CASH
                    </label>

                    <button class="btn" type="submit" name="bayar">Bayar</button>
                </form>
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
