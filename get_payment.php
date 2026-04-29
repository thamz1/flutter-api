<?php
include "koneksi.php";

$data = [];

// 🔥 BANK
$banks = [];
$q = mysqli_query($conn,"SELECT * FROM banks ORDER BY id DESC");

while($row = mysqli_fetch_assoc($q)){
    $banks[] = $row;
}

// 🔥 SETTINGS
$set = mysqli_query($conn,"SELECT * FROM settings LIMIT 1");
$s = mysqli_fetch_assoc($set);

echo json_encode([
    "success" => true,
    "banks" => $banks,
    "whatsapp" => $s['whatsapp'] ?? "",
    "nominal" => $s['nominal'] ?? "0",
    "masa_aktif" => $s['masa_aktif'] ?? "0"
]);

 
// include "koneksi.php";

// /// AMBIL WA
// $set = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM settings LIMIT 1"));

// /// AMBIL BANK
// $bank = mysqli_query($conn,"SELECT * FROM banks");

// $list = [];

// while($b = mysqli_fetch_assoc($bank)){
//     $list[] = $b;
// }

// // echo json_encode([
// //     "success"=>true,
// //     "whatsapp"=>$set['whatsapp'] ?? "",
// //     "banks"=>$list
// echo json_encode([
//     "success" => true,
//     "banks" => $banks,
//     "whatsapp" => $wa,
//     "nominal" => $data['nominal'],
//     "masa_aktif" => $data['masa_aktif']
// ]); 