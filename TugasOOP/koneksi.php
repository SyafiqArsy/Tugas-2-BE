<?php
$host = "localhost";
$user = "root";     // default Laragon/XAMPP
$pass = "";         // default kosong
$db   = "hotel_booking";

try {
    $koneksi = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
}
?>
