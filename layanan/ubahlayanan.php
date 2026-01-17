<?php
include "../connection.php";
$id = $_GET['id'];

$q = mysqli_query($conn, "SELECT * FROM layanan WHERE id_layanan=$id");
$d = mysqli_fetch_assoc($q);

if (isset($_POST['edit'])) {
    $nama = $_POST['nama'];
    $durasi = $_POST['durasi'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $status = $_POST['status'];
    $gambar = $_POST['gambar_lama'];

    $filename   = $_FILES['gambar']['name'];
    $tmp_name   = $_FILES['gambar']['tmp_name'];
    $tipe1      = explode('.', $filename);
    $tipe2      = strtolower(end($tipe1));
    $newname    = 'layanan_'.date('dmY_His').'.'.$tipe2;
    // validasi tipe file
    $tipe_file  = array('jpg', 'jpeg', 'png', 'webp', 'gif');

    if($filename != ''){
        // jika admin ganti gambar
        if(!in_array($tipe2, $tipe_file)){
            echo '<script>alert("FORMAT GAMBAR TIDAK DIIZINKAN, COBA LAGI YANG LAIN!")</script>';
        } else {
            unlink('gambar/'.$gambar);
            move_uploaded_file($tmp_name, 'gambar/'.$newname);
            $namagambar = $newname;
        }
    }else{
        // jika admin tidak ganti gambar
        $namagambar = $gambar;
    }


    mysqli_query($conn, "UPDATE layanan SET
        nama='$nama',
        durasi='$durasi',
        harga='$harga',
        deskripsi='$deskripsi',
        gambar='$namagambar',
        status='$status'
        WHERE id_layanan=$id
    ");

    header("Location: layanan.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data Layanan | Barbershop</title>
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
                <li><a href="layanan.php" class="active">Data Layanan</a></li>
                <li><a href="../pemesanan/pemesanan.php">Data Pesanan</a></li>
                <li><a href="../user/user.php">Data User</a></li>
                <li><a href="../keluar.php">Keluar</a></li>
            </ul>
        </div>
    </header>

    <div class="section">
        <div class="container">
            <h3>Ubah Data Layanan</h3>
            <div class="box">
            <form method="POST" enctype="multipart/form-data">

                Nama: <input type="text" name="nama" value="<?php echo $d['nama'] ?>" class="input-control">

                Durasi: <input type="number" name="durasi" value="<?php echo $d['durasi'] ?>" class="input-control">

                Harga: <input type="number" name="harga" value="<?php echo $d['harga'] ?>" class="input-control">

                Deskripsi:<textarea name="deskripsi" rows="4" cols="40" class="input-control"><?php echo $d['deskripsi'] ?></textarea>

                Gambar Lama:<br>
                <img src="gambar/<?php echo $d['gambar'] ?>" width="300"><br><br>

                Ganti Gambar:
                <label for="gambar" class="custom-file-wrapper">
                        <span class="custom-file-label">Masukkan file gambar baru (jpg, png, webp)</span>
                        <input type="file" id="gambar" name="gambar" class="input-control-file" accept=".jpg,.jpeg,.png,.webp,.gif">
                </label>
                <input type="hidden" name="gambar_lama" value="<?php echo $d['gambar'] ?>">

                Status:
                <select name="status" class="input-control">
                    <option value="1" <?php echo $d['status']==1 ? "selected" : "" ?>>Aktif</option>
                    <option value="0" <?php echo $d['status']==0 ? "selected" : "" ?>>Tidak Aktif</option>
                </select>

                <button name="edit" class="btn">Simpan Perubahan</button>
                <button class="btn"><a href="layanan.php">Kembali</a></button>
            </form>
        </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <small>Copyright &copy; 2025 - Kelompok 4</small>
        </div>
    </footer>

    <script>
        const inputFile = document.getElementById('gambar');
        const label = document.querySelector('.custom-file-label');
        const wrapper = document.querySelector('.custom-file-wrapper');

        inputFile.addEventListener('change', function () {
            if (inputFile.files.length > 0) {
                label.textContent = inputFile.files[0].name;
                wrapper.classList.add('active');
            } else {
                label.textContent = "Masukkan file gambar baru (jpg, png, webp)";
                wrapper.classList.remove('active');
            }
        });
    </script>
</body>
</html>