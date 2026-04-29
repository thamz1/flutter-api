<?php
include "koneksi.php";

$wa = $_POST['whatsapp'] ?? '';

if($wa == ''){
    echo json_encode([
        "success"=>false,
        "message"=>"Nomor WhatsApp kosong"
    ]);
    exit;
}

/// 🔥 CEK DATA SUDAH ADA ATAU BELUM
$cek = mysqli_query($conn, "SELECT * FROM settings LIMIT 1");

if(mysqli_num_rows($cek) > 0){

    /// UPDATE
    mysqli_query($conn, "UPDATE settings SET whatsapp='$wa'");

} else {

    /// INSERT
    mysqli_query($conn, "INSERT INTO settings(whatsapp) VALUES('$wa')");
}

echo json_encode([
    "success"=>true,
    "message"=>"Nomor WhatsApp berhasil disimpan"
]);