<?php
$host = "localhost";
$user = "root"; 
$pass = ""; 
$db   = "ppdb_smk_maju_jaya";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
