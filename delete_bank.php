<?php

error_reporting(0);
header('Content-Type: application/json');

include "koneksi.php";

$id = $_POST['id'] ?? '';

if($id == ''){
    echo json_encode([
        "success"=>false,
        "message"=>"ID kosong"
    ]);
    exit;
}

/// 🔥 QUERY DELETE
$q = mysqli_query($conn, "DELETE FROM banks WHERE id='$id'");

if($q){
    echo json_encode([
        "success"=>true,
        "message"=>"Data berhasil dihapus"
    ]);
}else{
    echo json_encode([
        "success"=>false,
        "message"=>"Gagal hapus data"
    ]);
}