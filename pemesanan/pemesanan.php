<?php
session_start();
include "../connection.php";
?>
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
            <h3>Data Pemesanan</h3>

            <form method="GET" style="margin-bottom:20px;">
                <input type="text" name="search" placeholder="Cari berdasarkan kode pembayaran..." style="padding:8px; width:250px;">
                <button type="submit" class="btn">Cari</button>
            </form>
            <div class="box">
                <table border="1" cellpadding="10" class="tabel-data-produk">
                <tr>
                    <th>Waktu</th>
                    <th>Pelanggan</th>
                    <th>Barberman</th>
                    <th>Layanan</th>
                    <th>Harga</th>
                    <th>Kode Pembayaran</th>
                    <th>Status pembayaran</th>
                </tr>

                <?php
                $search = isset($_GET['search']) ? $_GET['search'] : '';
                $q = mysqli_query($conn, "
                    SELECT p.*, 
                        u.nama AS username, 
                        l.nama AS layanan, 
                        l.harga AS harga_layanan,
                        b.nama AS barberman, 
                        pm.metode AS metode_bayar,
                        pm.status AS status_bayar,
                        pm.kode AS kode_bayar,
                        pm.id_pembayaran
                    FROM pemesanan p
                    JOIN user u ON p.id_user=u.id_user
                    JOIN layanan l ON p.id_layanan=l.id_layanan
                    JOIN barberman b ON p.id_barberman=b.id_barberman
                    LEFT JOIN pembayaran pm ON pm.id_pemesanan = p.id_pemesanan
                    " . ($search != "" ? " WHERE pm.kode LIKE '%$search%'" : "") . "
                    ORDER BY p.id_pemesanan DESC
                ");

                while ($d = mysqli_fetch_assoc($q)) {
                $tanggal = strtotime($d['tanggal']);
                $jam     = strtotime($d['jam']);
                ?>
                <tr>
                    <td><?php echo date("D, d M Y", $tanggal).' '.date("H:i", $jam) ?></td>
                    <td><?php echo $d['username'] ?></td>
                    <td><?php echo $d['barberman'] ?></td>
                    <td><?php echo $d['layanan'] ?></td>
                    <td><?php echo number_format($d['harga_layanan'],0,",","."); ?></td>
                    <td><?php echo $d['kode_bayar'] ? $d['kode_bayar'] : '-'; ?></td>
                    <td>
                        <?php
                            if ($d['status'] == 0) {
                                echo "<span style='color:green;'>Sudah selesai</span>";
                            }
                            else if ($d['status'] == 1) {
                                echo "<span style='color:orange;'>Sedang akan membayar</span>";
                            }
                            else if ($d['status'] == 2) {
                            
                                // METODE QRIS
                                if ($d['status_bayar'] == 0 && $d['metode_bayar'] == "QRIS") {
                                    echo "<span style='color:blue;'>Menunggu pembayaran QRIS</span>";
                                }
                            
                                // METODE CASH
                                else if ($d['status_bayar'] == 0 && $d['metode_bayar'] == "CASH") {
                                    echo "<button class='btn'><a href='bayarcash.php?id=" . $d['id_pemesanan'] . "'>Bayar Cash</a></button>";
                                }
                            
                                // SUDAH BAYAR (status pembayaran = 1)
                                else if ($d['status_bayar'] == 1) {
                                    echo "<span style='color:green;'>Menunggu verifikasi</span>";
                                    echo " <button class='btn' onclick=\"location.href='selesai.php?id_pemesanan=".$d['id_pemesanan']."'\">Selesaikan</button>";
                                }
                            
                                else {
                                    echo "-";
                                }
                            }
                        ?>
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