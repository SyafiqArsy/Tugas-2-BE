<?php
require_once "Form.php";
$form = new Form("AksiBooking.php", "post");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Booking Hotel</title>
</head>
<body>
    <h2>Form Booking Kamar Hotel</h2>
    <?php
    // Input text
    $form->addText("nama", "Nama Lengkap");
    $form->addText("email", "Email");

    // Radio: jenis kamar
    $form->addRadio("jenis_kamar", "Jenis Kamar", [
        "standar" => "Standar",
        "deluxe" => "Deluxe",
        "premium" => "Premium"
    ]);

    // Dropdown: lama menginap
    $form->addDropdown("lama_inap", "Lama Menginap", [
        "1" => "1 Malam",
        "2" => "2 Malam",
        "3" => "3 Malam",
        "5" => "5 Malam",
        "7" => "7 Malam"
    ]);

    // Checkbox: fasilitas tambahan
    $form->addCheckbox("fasilitas[]", "Fasilitas Tambahan", [
        "makan_malam" => "Makan Malam",
        "gym" => "Gym",
        "extra_bed" => "Extra Bed"
    ]);

    // Textarea: catatan
    $form->addTextarea("catatan", "Catatan Tambahan");

    // Password: voucher
    $form->addPassword("voucher", "Voucher");

    // Tombol submit
    $form->addSubmit("Pesan Sekarang");

    $form->display();
    ?>
</body>
</html>
