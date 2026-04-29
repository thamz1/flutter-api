<?php
include "koneksi.php";

$nama   = $_POST['nama_bank'] ?? '';
$jenis  = $_POST['jenis_bank'] ?? '';
$norek  = $_POST['no_rek'] ?? '';

if($nama == '' || $jenis == '' || $norek == ''){
    echo json_encode([
        "success"=>false,
        "message"=>"Data tidak lengkap"
    ]);
    exit;
}

mysqli_query($conn, "INSERT INTO banks(nama_bank, jenis_bank, no_rek) 
VALUES('$nama','$jenis','$norek')");

echo json_encode([
    "success"=>true,
    "message"=>"Rekening berhasil ditambahkan"
]);