<?php

error_reporting(0);
header('Content-Type: application/json');

include "koneksi.php";

/// 🔥 AMBIL DATA
$nominal     = $_POST['nominal'] ?? '';
$masa_aktif  = $_POST['masa_aktif'] ?? '';
$whatsapp    = $_POST['whatsapp'] ?? '';

/// 🔐 VALIDASI
if($nominal == '' || $masa_aktif == ''){
    echo json_encode([
        "success" => false,
        "message" => "Nominal dan masa aktif wajib diisi"
    ]);
    exit;
}

/// 🔢 VALIDASI ANGKA
if(!is_numeric($nominal) || !is_numeric($masa_aktif)){
    echo json_encode([
        "success" => false,
        "message" => "Nominal dan masa aktif harus angka"
    ]);
    exit;
}

/// 🔥 CEK DATA SUDAH ADA ATAU BELUM
$cek = mysqli_query($conn, "SELECT * FROM settings LIMIT 1");

if(mysqli_num_rows($cek) > 0){

    /// 🔄 UPDATE
    $q = mysqli_query($conn, "
        UPDATE settings SET
        nominal='$nominal',
        masa_aktif='$masa_aktif',
        whatsapp='$whatsapp'
    ");

}else{

    /// ➕ INSERT
    $q = mysqli_query($conn, "
        INSERT INTO settings (nominal, masa_aktif, whatsapp)
        VALUES ('$nominal', '$masa_aktif', '$whatsapp')
    ");
}

/// ❌ ERROR QUERY
if(!$q){
    echo json_encode([
        "success" => false,
        "message" => "Query error: ".mysqli_error($conn)
    ]);
    exit;
}

/// ✅ SUCCESS
echo json_encode([
    "success" => true,
    "message" => "Setting berhasil disimpan"
]);