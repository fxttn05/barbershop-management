<?php
session_start();
include 'connection.php';

// login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

// ambil id layanan
if (!isset($_GET['id_layanan'])) {
    echo "<script>alert('Layanan tidak ditemukan'); location.href='produk.php';</script>";
    exit;
}
$id_layanan = $_GET['id_layanan'];

// ambil data layanan full
$q = mysqli_query($conn, "SELECT * FROM layanan WHERE id_layanan = $id_layanan");
$layanan = mysqli_fetch_assoc($q);

if (!$layanan) {
    echo "<script>alert('Layanan tidak ditemukan'); location.href='produk.php';</script>";
    exit;
}
// durasi layanan dalam menit
$durasi = intval($layanan['durasi']);

// buat jam available nya

// jam buka tutup
$open = strtotime("09:00");
$close = strtotime("21:00");

// waktu sekarang dibulatkan ke kelipatan durasi
$now = time();
$mod = $now % ($durasi * 60);
$start = $now + (($durasi * 60) - $mod);
if ($start < $open) $start = $open;
if ($start > $close) $start = $close;

// ambil jam yang sudah dipesan hari ini di layanan yang dipilih
$tanggal_hari_ini = date("Y-m-d");
$booked = [];
$cek = mysqli_query($conn, "
    SELECT jam FROM pemesanan 
    WHERE id_layanan = $id_layanan AND tanggal = '$tanggal_hari_ini'
");

while ($c = mysqli_fetch_assoc($cek)) {
    $booked[] = $c['jam'];
}

// barberman sesuai layanan
$ambil_b = mysqli_query($conn, "
    SELECT * FROM barberman WHERE spesialisasi = '".$layanan['nama']."'
");
$barber = mysqli_fetch_assoc($ambil_b);

//simpan data
if (isset($_POST['submit'])) {

    $id_user = $_SESSION['id_user'];
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];
    $id_layanan = $_POST['id_layanan'];
    $id_barberman = $_POST['id_barberman'] ?? NULL;

    $query = "
        INSERT INTO pemesanan (id_user, id_layanan, id_barberman, tanggal, jam, status)
        VALUES ('$id_user', '$id_layanan', ".($id_barberman ? "'$id_barberman'" : "NULL").", '$tanggal', '$jam', 1)
    ";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Pesanan berhasil dibuat!'); location.href='pesanansaya.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan pesanan');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barbershop | Pemesanan</title>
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
                <li><a href="pesanansaya.php">Pesanan Saya</a></li>
                <li><a href="keluar.php">keluar</a></li>
            </ul>
        </div>
    </header>

    <div class="section2">
        <div class="pemesanan">
            <h2>Pesanan Anda</h2>
    
            <form method="POST" onsubmit="return confirm('Apakah pesanan sudah sesuai?')" class="formpemesanan">
                
                <!-- layanan -->
                <div class="foto-judul">
                    <img src="./layanan/gambar/<?php echo $layanan['gambar'] ?>" alt="">
                    <div>
                        <h3><?php echo $layanan['nama']?></h3>

                        <!-- Nama User -->
                        <label>Nama Pemesan</label>
                        <p class="no-edit"><?php echo $_SESSION['nama']?></p>

                        <!-- Barberman -->
                        <label>Barberman</label>
                        <?php if ($barber): ?>
                            <p class="no-edit"><?php echo $barber['nama']?></p>
                            
                        <?php else: ?>
                            <p class="no-edit">Tidak tersedia hari ini</p>
                        <?php endif; ?>
                    </div> 
                </div>

                <!-- hidden -->
                <input type="hidden" name="id_layanan" value="<?=$id_layanan?>">
                <input type="hidden" name="id_barberman" value="<?php echo $barber['id_barberman']?>">
                <input type="hidden" name="id_user" value="<?php echo $_SESSION['id_user']?>">

                <!-- Jam -->
                <label>Jam Pemesanan</label>
                <select class="input-control" name="jam" required>
                    <option value="">Pilih Jam</option>
    
                    <?php
                    for ($t = $start; $t <= $close; $t += ($durasi * 60)) {
                        $jam = date("H:i", $t);
    
                        // lewati yang sudah dipesan
                        if (in_array($jam, $booked)) continue;
    
                        echo "<option value='$jam'>$jam</option>";
                    }
                    ?>
                </select>

                <!-- Tanggal -->
                <label>Tanggal Pemesanan</label>
                <input type="date" name="tanggal" class="input-control" required>
    
                <!-- Submit -->
                <button type="submit" name="submit" class="btn">Kirim Pesanan</button>
    
            </form>
        </div>
    </div>

    <footer>
        <div class="container">
            <small>Copyright &copy; 2025 </small>
        </div>
    </footer>
</body>
</html>
