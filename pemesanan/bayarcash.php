<?php
session_start();
include "../connection.php";

// --- CEK PARAMETER ---
if (!isset($_GET['id'])) {
    echo "ID pemesanan tidak ditemukan";
    exit;
}

$id_pemesanan = intval($_GET['id']);

// --- AMBIL DATA PEMESANAN ---
$q = mysqli_query($conn, "
    SELECT p.*, 
           l.nama AS nama_layanan, 
           l.harga AS harga_layanan,
           l.gambar AS foto_layanan,
           b.nama AS nama_barberman,
           u.nama AS nama_pemesan,
           pm.id_pembayaran,
           pm.kode AS kode_pembayaran
    FROM pemesanan p
    JOIN layanan l ON p.id_layanan=l.id_layanan
    JOIN barberman b ON p.id_barberman=b.id_barberman
    JOIN user u ON p.id_user=u.id_user
    JOIN pembayaran pm ON pm.id_pemesanan=p.id_pemesanan
    WHERE p.id_pemesanan = $id_pemesanan
");

if (mysqli_num_rows($q) == 0) {
    echo "Data tidak ditemukan";
    exit;
}

$d = mysqli_fetch_assoc($q);
$tanggal = strtotime($d['tanggal']);
$jam     = strtotime($d['jam']);

// Jika tombol "Sudah Bayar" ditekan
if (isset($_POST['selesai'])) {

    $id_pembayaran = $d['id_pembayaran'];

    mysqli_query($conn, "UPDATE pembayaran SET status = 1 WHERE id_pembayaran = $id_pembayaran");
    mysqli_query($conn, "UPDATE pemesanan SET status = 0 WHERE id_pemesanan = $id_pemesanan");

    echo "<script>
            alert('Pembayaran Cash berhasil!');
            window.location.href = 'admin/pemesanan/pemesanan.php';
          </script>";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pemesanan | Barbershop</title>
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
                <li><a href="pemesanan.php"  class="active">Data Pesanan</a></li>
                <li><a href="../user/user.php">Data User</a></li>
                <li><a href="../keluar.php">Keluar</a></li>
            </ul>
        </div>
    </header>

    <div class="section">
        <div class="container">
        
            <h3>Pembayaran Cash</h3>
            <div class="pembayaranCash">
                <div class="kiri">
                    <img src="../layanan/gambar/<?php echo $d['foto_layanan']; ?>">
                </div>
                <div class="kanan">
                    <h3><?php echo $d['nama_layanan']; ?></h3>
                    <p><b>Pemesan:</b> <?php echo $d['nama_pemesan']; ?></p>
                    <p><b>Barberman:</b> <?php echo $d['nama_barberman']; ?></p>
                    <p><b>Kode Pembayaran:</b> <?php echo $d['kode_pembayaran']; ?></p>
                    <p><b>tanggal pemesanan:</b> <?php echo date("H:i", $jam).' '.date("D, d M Y", $tanggal); ?></p>
                    <p><b>Harga:</b><br>
                        <span style="font-size:20px; font-weight:bold;"> 
                            Rp <?php echo number_format($d['harga_layanan'],0,",","."); ?>
                        </span>
                    </p>
                
                
                    <form method="POST">
                        <button type="submit" name="selesai" class="btn">
                            Sudah Bayar (Cash)
                        </button>
                    </form>
                    <button class="btn"><a href="pemesanan.php">Kembali</a></button>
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
