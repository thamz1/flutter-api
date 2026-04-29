<?php 

error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json');

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");

include "koneksi.php";

$username   = $_POST['username'] ?? '';
$password   = $_POST['password'] ?? '';
$device_id  = $_POST['device_id'] ?? '';

/// ✅ VALIDASI
if($username == '' || $password == '' || $device_id == ''){
    echo json_encode([
        "success" => false,
        "message" => "Data tidak lengkap"
    ]);
    exit;
}

/// ✅ AMBIL USER
$q = mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");

if(!$q){
    echo json_encode([
        "success"=>false,
        "message"=>"Query error"
    ]);
    exit;
}

$data = mysqli_fetch_assoc($q);

/// ❌ USER TIDAK ADA
if(!$data){
    echo json_encode([
        "success"=>false,
        "message"=>"User tidak ditemukan"
    ]);
    exit;
}

/// 🔐 CEK PASSWORD (HASH / NON HASH)
if(
    $data['password'] != $password && 
    !password_verify($password, $data['password'])
){
    echo json_encode([
        "success"=>false,
        "message"=>"Password salah"
    ]);
    exit;
}

/// 🔴 CEK STATUS AKTIF
if($data['is_active'] == 0){
    echo json_encode([
        "success"=>false,
        "message"=>"Akun dinonaktifkan admin"
    ]);
    exit;
}

/// 🔴 CEK EXPIRED
/// 🔴 CEK EXPIRED (VERSI AMAN)
date_default_timezone_set('Asia/Jakarta');

if(!empty($data['expired_at'])){

    $expired = strtotime($data['expired_at']);
    $now = time();

    if($expired === false){
        echo json_encode([
            "success"=>false,
            "message"=>"Format tanggal expired salah"
        ]);
        exit;
    }

    if($now > $expired){
        echo json_encode([
            "success"=>false,
        "expired"=>true, // 🔥 INI PENTING
            "message"=>"Silahkan Lakukan Pembayaran, Untuk Mengaktifkan Akun"
        ]);
        exit;
    }

}
// if($data['expired_at'] != null && strtotime($data['expired_at']) < time()){
//     echo json_encode([
//         "success"=>false,
//         "message"=>"Masa aktif akun sudah habis"
//     ]);
//     exit;
// }

/// 🔥 ADMIN BYPASS (SETELAH VALIDASI)
if($data['role'] == 'admin'){

    $token = md5(uniqid());

    mysqli_query($conn,"
        UPDATE users 
        SET login_token='$token'
        WHERE id='".$data['id']."'
    ");

    echo json_encode([
        "success"=>true,
        "nama"=>$data['nama'],
        "role"=>$data['role'],
        "token"=>$token,
        "expired_at"=>$data['expired_at'] ?? ""
    ]);
    exit;
}

/// 🔒 CEK MULTI DEVICE (USER SAJA)
if(
    !empty($data['device_id']) && 
    $data['device_id'] != $device_id
){
    echo json_encode([
        "success"=>false,
        "force_logout"=>true,
        "message"=>"Akun sedang digunakan di perangkat lain"
    ]);
    exit;
}

/// 🔑 BUAT TOKEN
$token = md5(uniqid());

/// 🔄 UPDATE USER
mysqli_query($conn,"
    UPDATE users 
    SET device_id='$device_id', login_token='$token'
    WHERE id='".$data['id']."'
");

echo json_encode([
    "success"=>true,
    "nama"=>$data['nama'],
    "role"=>$data['role'],
    "token"=>$token,
    "expired_at"=>$data['expired_at'] ?? ""
]);
 
// header('Content-Type: application/json');
// include "koneksi.php";

// $username   = $_POST['username'] ?? '';
// $password   = $_POST['password'] ?? '';
// $device_id  = $_POST['device_id'] ?? '';

// /// VALIDASI
// if($username == '' || $password == '' || $device_id == ''){
//     echo json_encode([
//         "success" => false,
//         "message" => "Data tidak lengkap"
//     ]);
//     exit;
// }

// /// AMBIL USER
// $q = mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");
// $data = mysqli_fetch_assoc($q);

// /// CEK USER
// if(!$data){
//     echo json_encode([
//         "success"=>false,
//         "message"=>"User tidak ditemukan"
//     ]);
//     exit;
// }
// /// ✅ ADMIN BYPASS
// if($user['role'] == 'admin'){
//   echo json_encode([
//     "success"=>true,
//     "message"=>"Admin bebas login multi device"
//   ]);
//   exit;
// }

// /// CEK PASSWORD (SUPPORT HASH / NON HASH)
// if(
//     $data['password'] != $password && 
//     !password_verify($password, $data['password'])
// ){
//     echo json_encode([
//         "success"=>false,
//         "message"=>"Password salah"
//     ]);
//     exit;
// }

// /// 🔒 CEK DEVICE
// if(
//     !empty($data['device_id']) && 
//     $data['device_id'] != $device_id
// ){
//     echo json_encode([
//         "success"=>false,
//         "force_logout"=>true, // 🔥 WAJIB untuk Flutter
//         "message"=>"Akun sedang digunakan di perangkat lain"
//     ]);
//     exit;
// }

// // // ❌ CEK STATUS AKTIF
// // if($data['is_active'] == 0){
// //     echo json_encode([
// //         "success"=>false,
// //         "message"=>"Akun dinonaktifkan admin"
// //     ]);
// //     exit;
// // }

// // ❌ CEK EXPIRED
// if($data['expired_at'] != null && strtotime($data['expired_at']) < time()){
//     echo json_encode([
//         "success"=>false,
//         "message"=>"Masa aktif akun sudah habis"
//     ]);
//     exit;
// }

// /// 🔑 BUAT TOKEN
// $token = md5(uniqid());

// /// UPDATE USER
// mysqli_query($conn,"
//     UPDATE users 
//     SET device_id='$device_id', login_token='$token'
//     WHERE id='".$data['id']."'
// ");

// echo json_encode([
//     "success"=>true,
//     "nama"=>$data['nama'],
//     "role"=>$data['role'],
//     "token"=>$token
// ]);


// header('Content-Type: application/json');
// include "koneksi.php";

// $username   = $_POST['username'];
// $password   = $_POST['password'];
// $device_id  = $_POST['device_id'];

// $q = mysqli_query($conn,"SELECT * FROM users WHERE username='$username' AND password='$password'");
// $data = mysqli_fetch_assoc($q);

// if($data){

//     /// 🔒 CEK DEVICE
//     if($data['device_id'] != "" && $data['device_id'] != $device_id){
//         echo json_encode([
//             "success"=>false,
//             "message"=>"Akun sedang digunakan di perangkat lain"
//         ]);
//         exit;
//     }

//     /// TOKEN
//     $token = md5(uniqid());

//     mysqli_query($conn,"
//         UPDATE users 
//         SET device_id='$device_id', login_token='$token'
//         WHERE id='".$data['id']."'
//     ");

//     echo json_encode([
//         "success"=>true,
//         "nama"=>$data['nama'],
//         "role"=>$data['role'],
//         "token"=>$token
//     ]);

// }else{
//     echo json_encode([
//         "success"=>false,
//         "message"=>"Username / Password salah"
//     ]);
// }


// include "koneksi.php";

// $username = isset($_POST['username']) ? $_POST['username'] : '';
// $password = isset($_POST['password']) ? $_POST['password'] : '';

// if($username == '' || $password == ''){
//     echo json_encode([
//         "success"=>false,
//         "message"=>"Username atau password kosong"
//     ]);
//     exit;
// }

// $query = mysqli_query($conn,"SELECT * FROM users WHERE username='$username' AND password='$password'");
// $data = mysqli_fetch_assoc($query);

// if($data){

//     echo json_encode([
//         "success"=>true,
//         "nama"=>$data['nama'],
//         "role"=>$data['role']
//     ]);

// }else{

//     echo json_encode([
//         "success"=>false,
//         "message"=>"Login gagal"
//     ]);

// }
 