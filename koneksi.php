<?php
$host = "localhost";
$user = "root";
$pass = "";      // Password default Laragon biasanya kosong
$db   = "db_watering"; // Pastikan nama database ini sudah Anda buat di HeidiSQL

// Membuat koneksi ke database
$conn = new mysqli($host, $user, $pass, $db);

// Cek apakah koneksi berhasil
if ($conn->connect_error) {
    die("Koneksi Gagal: " . $conn->connect_error);
}
?>