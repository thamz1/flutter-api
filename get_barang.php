<?php

header('Content-Type: application/json');
error_reporting(0); // 🔥 penting: hilangkan HTML error

include "koneksi.php";

$username = $_POST['username'] ?? '';
$token    = $_POST['token'] ?? '';

/// 🔒 VALIDASI INPUT
if($username == '' || $token == ''){
    echo json_encode([
        "success" => false,
        "message" => "Unauthorized"
    ]);
    exit;
}

/// 🔍 CEK SESSION USER
$cek = mysqli_query($conn, "
    SELECT * FROM users 
    WHERE username='$username' 
    AND login_token='$token'
");

$user = mysqli_fetch_assoc($cek);

if(!$user){
    echo json_encode([
        "success" => false,
        "message" => "Session habis / login di device lain"
    ]);
    exit;
}

/// ⏰ CEK EXPIRED (PINDAH KE SINI ❗)
if($user['expired_at'] != null && strtotime($user['expired_at']) < time()){
    
    // paksa logout
    mysqli_query($conn, "
        UPDATE users 
        SET device_id='', login_token=''
        WHERE id='".$user['id']."'
    ");

    echo json_encode([
        "success"=>false,
        "message"=>"Session expired, silakan login ulang"
    ]);
    exit;
}

/// 📦 AMBIL DATA BARANG
$q = mysqli_query($conn,"SELECT * FROM barang ORDER BY id DESC");

$data = [];

while($row = mysqli_fetch_assoc($q)){

    /// 🔥 PASTIKAN ID TIDAK NULL
    $row['id'] = $row['id'] ?? 0;

    $data[] = $row;
}

/// ✅ RESPONSE JSON BERSIH
echo json_encode([
  "debug" => "FILE INI YANG KEPAKAI",
  "success"=>true,
  "data"=>$data
]);
// echo json_encode([
//   "success"=>true,
//   "data"=>$data
// ]);


// header('Content-Type: application/json');
// include "koneksi.php";

// $username = $_POST['username'] ?? '';
// $token    = $_POST['token'] ?? '';

// /// VALIDASI
// if($username == '' || $token == ''){
//     echo json_encode([
//         "success" => false,
//         "message" => "Unauthorized"
//     ]);
//     exit;
// }

// // CEK EXPIRED
// if($user['expired_at'] != null && strtotime($user['expired_at']) < time()){
    
//     // paksa logout
//     mysqli_query($conn, "
//         UPDATE users 
//         SET device_id='', login_token=''
//         WHERE id='".$user['id']."'
//     ");

//     echo json_encode([
//         "success"=>false,
//         "message"=>"Session expired, silakan login ulang"
//     ]);
//     exit;
// }

// /// CEK SESSION
// $cek = mysqli_query($conn, "
//     SELECT * FROM users 
//     WHERE username='$username' 
//     AND login_token='$token'
// ");

// $user = mysqli_fetch_assoc($cek);

// if(!$user){
//     echo json_encode([
//         "success" => false,
//         "message" => "Session habis / login di device lain"
//     ]);
//     exit;
// }

// /// AMBIL DATA
// $q = mysqli_query($conn,"SELECT * FROM barang");

// $data = [];

// while($row = mysqli_fetch_assoc($q)){
//   $data[] = $row;
// }

// echo json_encode([
//   "success"=>true,
//   "data"=>$data
// ]);
// // include "koneksi.php";

// // $q = mysqli_query($conn,"SELECT * FROM barang");

// // $data = [];

// // while($row = mysqli_fetch_assoc($q)){
// //   $data[] = $row;
// // }

// // echo json_encode([
// //   "success"=>true,
// //   "data"=>$data
// // ]);