<?php 
    session_start();
    include 'connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barbershop | Pesanan saya</title>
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
                <li><a href="produk.php">Booking</a></li>
                <li><a href="FAQ.php">FAQ</a></li>
                <?php if (!isset($_SESSION['id_user'])){ ?>
                    <li><a href="login.php">Login</a></li>
                <?php } else { ?>
                    <li><a href="pesanansaya.php" class="active">Pesanan Saya</a></li>
                    <li><a href="keluar.php">keluar</a></li>
                <?php } ?>
            </ul>
        </div>
    </header>
    
    <div class="section2">
        <div class="pesanan">
            <h2>Pesanan Anda</h2>
            <div class="kumpulan-pesanan">
                <?php
                $q = mysqli_query($conn, "SELECT * FROM pemesanan WHERE id_user = ".$_SESSION['id_user']);

                if (mysqli_num_rows($q) > 0) {
                ?>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Nama Layanan</th>
                        <th>Waktu</th>
                        <th>Harga</th>
                        <th>Status</th>
                    </tr>

                    <?php while ($d = mysqli_fetch_assoc($q)) { 
                        
                        // Ambil data layanan
                        $qLayanan = mysqli_query($conn, "SELECT nama, harga FROM layanan WHERE id_layanan = ".$d['id_layanan']);
                        $layanan = mysqli_fetch_assoc($qLayanan);

                        // Waktu
                        $tanggal = strtotime($d['tanggal']);
                        $jam     = strtotime($d['jam']);

                        // Cek pembayaran (jika ada)
                        $qBayar = mysqli_query($conn, 
                            "SELECT * FROM pembayaran 
                            WHERE id_pemesanan = ".$d['id_pemesanan']." 
                            ORDER BY id_pembayaran DESC LIMIT 1"
                        );
                        $bayar = mysqli_fetch_assoc($qBayar); // bisa null

                    ?>
                    <tr>
                        <td>BBS-0<?php echo $d['id_pemesanan']; ?></td>
                        <td><?php echo $layanan['nama']; ?></td>
                        <td><?php echo date("H:i", $jam) . ' ' . date("d-m-Y", $tanggal); ?></td>
                        <td>Rp <?php echo number_format($layanan['harga'], 0, ",", "."); ?></td>

                        <td>
                            <?php 
                            if ($d['status'] == 0) {
                                echo "<p>Sudah selesai</p>";
                            }

                            else if ($d['status'] == 1) {
                                echo "<button class='btn' onclick=\"location.href='bayar.php?id=".$d['id_pemesanan']."'\">Bayar Sekarang</button>";
                            }

                            else if ($d['status'] == 2) {

                                if ($bayar) {

                                    if ($bayar['status'] == 0) {
                                        
                                        if ($bayar['metode'] == "CASH") { ?>
                                            <button class='btn bayarCashBtn' data-idpemesanan="<?php echo $d['id_pemesanan'] ?>" data-kode="<?php echo $bayar['kode'] ?>">Bayar Cash</button>
                                        <?php } 
                                        else if ($bayar['metode'] == "QRIS") { ?>
                                            <button class="btn bayarQrisBtn" data-idpemesanan="<?php echo $d['id_pemesanan']; ?>">Bayar QRIS</button>
                                        <?php }

                                    } 
                                    // pembayaran.status = 1 → selesai
                                    else {
                                        echo "<p>Pembayaran selesai</p>";
                                    }

                                } else {
                                    // fallback: jika status = 2 tapi record pembayaran hilang
                                    echo "<p>Menunggu pembayaran</p>";
                                }
                            }
                            ?>
                        </td>

                    </tr>
                    <?php } ?>
                </table>
                <?php } else { ?>
                <p class="tidak-ada">Anda belum memiliki pesanan apapun, silahkan kembali ke halaman booking</p>
                <?php } ?>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <small>Copyright &copy; 2025 </small>
        </div>
    </footer>

    <!-- MODAL QRIS -->
    <div id="qrisModal" class="modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); justify-content:center; align-items:center;">

        <div style="background:white; padding:20px; border-radius:10px; text-align:center; width:300px; position:relative;">

            <!-- TOMBOL CLOSE -->
            <span id="closeQrisModal" style="position:absolute; top:10px; right:15px; cursor:pointer; font-size:20px; font-weight:bold;">
                &times;
            </span>

            <h3>Scan QRIS</h3>

            <img src="./assets/QRIS-spesimen.png" width="200" style="margin-top:10px;">

            <br><br>
            <button id="btnSudahBayar" class="btn btn-success">Sudah Bayar</button>
        </div>
    </div>

    <!-- MODAL QRIS BAYAR -->
    <div id="cashModal" class="modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;background:rgba(0,0,0,0.6); justify-content:center; align-items:center;">
        <div style="background:white; padding:20px; border-radius:12px; text-align:center; width:320px; position:relative;">
            <!-- Tombol Close X -->
            <span id="closeQrisModal" style="position:absolute; top:10px; right:15px; cursor:pointer; font-size:22px; font-weight:bold;">&times;</span>
            <h3 style="margin-top:10px;">Scan QRIS</h3>
                    
            <img src="./assets/QRIS-spesimen.png" width="200" style="margin: 10px auto;">
                    
            <p id="kodePembayaranText" style="font-weight:bold; margin-top:10px;">P</p>

            <p style="margin-top:15px; font-size:20px; color:#444;">Tunjukkan kode ini di barbershop</p>
        </div>
    </div>

    <script>
    document.querySelectorAll(".bayarQrisBtn").forEach(function(btn) {
        btn.addEventListener("click", function() {

            const idPemesanan = this.dataset.idpemesanan;

            // Simpan id pemesanan untuk tombol “Sudah Bayar”
            document.getElementById("btnSudahBayar").setAttribute("data-id", idPemesanan);

            document.getElementById("qrisModal").style.display = "flex";
        });
    });

    document.getElementById("closeQrisModal").onclick = function() {
        document.getElementById("qrisModal").style.display = "none";
    };

    window.onclick = function(event) {
        if (event.target.id === "qrisModal") {
            document.getElementById("qrisModal").style.display = "none";
        }
    };

    document.getElementById("btnSudahBayar").onclick = function() {
        const idPemesanan = this.getAttribute("data-id");
        window.location.href = "proses_bayar.php?id_pemesanan=" + idPemesanan;
    };

    document.querySelectorAll(".bayarCashBtn").forEach(function(btn) {
        btn.addEventListener("click", function() {

            const kode = this.dataset.kode;
            document.getElementById("kodePembayaranText").innerText = kode;
            document.getElementById("cashModal").style.display = "flex";
        });
    });

    document.getElementById("closeQrisModal").onclick = function() {
        document.getElementById("cashModal").style.display = "none";
    };

    window.onclick = function(event) {
        if (event.target.id === "cashModal") {
            document.getElementById("cashModal").style.display = "none";
        }
    };
    </script>

</body>
</html>