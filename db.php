<?php
$host = "localhost";
$user = "root";      // username MySQL (default: root)
$pass = "";          // password MySQL (kosong di XAMPP/MAMP)
$db   = "blog_pribadi";

// buat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
