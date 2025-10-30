<?php
// Koneksi ke database MySQL tanpa spasi di nama database
$conn = new mysqli("localhost", "root", "", "ecommerce2");

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
