<?php
$host = "localhost";
$user = "root";
$pass = "";      // Default Laragon kosong
$db   = "db_watering"; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi Database Gagal: " . $conn->connect_error);
}
?>