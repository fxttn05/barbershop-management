<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Barbershop</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
</head>
<body id="bg-login">
    <div class="box-login">
        <h1>Barbershop</h1>
        <h2>Login</h2>        
            <form method="POST">
                <input type="text" name="email" placeholder="Masukkan email" class="input-control">
                <input type="password" name="password" placeholder="Masukkan Password" class="input-control">
                <div class="log-but">
                    <button name="login" class="btn">Login</button>
                    <button class="btn"><a href="register.php">Register</a></button>
                </div>
                <a href="/barbershop/">Kembali ke halaman utama</a>
            </form>
            <?php
                session_start();
                include "connection.php";

                if (isset($_POST['login'])) {
                    $email = $_POST['email'];
                    $pass = $_POST['password'];
                
                    $q = mysqli_query($conn, "SELECT * FROM user WHERE email='$email' AND password='$pass'");
                    $row = mysqli_fetch_assoc($q);
                
                    if ($row) {
                        $_SESSION['id_user'] = $row['id_user'];
                        $_SESSION['nama'] = $row['nama'];
                        $_SESSION['isadmin'] = $row['isadmin'];
                    
                        if ($row['isadmin'] == 1) {
                            header("Location: dashboard.php");
                        } else {
                            header("Location: index.php");
                        }
                        exit();
                    } else {
                        echo "<script>alert('USERNAME atau PASSWORD anda salah!! SILAHKAN COBA LAGI');</script>";
                    }
                }
            ?>
    </div>
</body>
</html>