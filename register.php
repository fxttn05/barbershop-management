<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Barbershop</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
</head>
<body id="bg-login">
    <div class="box-login">
        <h1>Barbershop</h1>
        <h2>Register</h2>        
            <form method="POST">
                <input type="text" name="nama" placeholder="Masukkan nama anda" class="input-control">
                <input type="text" name="email" placeholder="Masukkan email anda" class="input-control">
                <input type="password" name="password" placeholder="Masukkan password anda" class="input-control">
                <input type="text" name="no_hp" placeholder="Masukkan nomor HP anda (Ex:08..)" class="input-control">
                <textarea type="text" name="alamat" placeholder="Masukkan alamat anda" class="input-control"></textarea>
            
                <button name="register" class="btn">Register</button>
            </form>
            
            <a href="login.php">Kembali ke login</a>
            <?php
                include "connection.php";

                if (isset($_POST['register'])) {
                    $nama   = $_POST['nama'];
                    $email  = $_POST['email'];
                    $pass   = $_POST['password'];
                    $hp     = $_POST['no_hp'];
                    $alamat = $_POST['alamat'];
                
                    $q = mysqli_query($conn, "INSERT INTO user VALUES (
                        '', '$nama', '$hp', '$email', '$pass', '$alamat', '0'
                    )");

                    if ($q) {
                        header("Location: login.php");
                        exit();
                    } else {
                        echo "Gagal register!";
                    }
                }
            ?>
    </div>
</body>
</html>