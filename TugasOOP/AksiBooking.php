<?php
require_once "koneksi.php";
require_once "Booking.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking = new Booking($koneksi);

    $booking->nama        = $_POST['nama'];
    $booking->email       = $_POST['email'];
    $booking->jenis_kamar = $_POST['jenis_kamar'];
    $booking->lama_inap   = $_POST['lama_inap'];
    $booking->fasilitas   = isset($_POST['fasilitas']) ? implode(", ", $_POST['fasilitas']) : "";
    $booking->catatan     = $_POST['catatan'];
    $booking->voucher     = $_POST['voucher'];
    $booking->tanggal     = date("Y-m-d H:i:s");

    if ($booking->insert()) {
        echo "Booking berhasil disimpan!";
        echo "<br><a href='form-booking.php'>Kembali</a>";
    } else {
        echo "Terjadi kesalahan saat booking.";
    }
}
?>
