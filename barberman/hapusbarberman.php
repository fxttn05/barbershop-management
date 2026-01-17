<?php
include "../connection.php";
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM barberman WHERE id_barberman=$id");
header("Location: barberman.php");
exit();