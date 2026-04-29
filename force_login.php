<?php

header('Content-Type: application/json');
include "koneksi.php";

$username  = $_POST['username'] ?? '';
$password  = $_POST['password'] ?? '';
$device_id = $_POST['device_id'] ?? '';

/// VALIDASI
if($username == '' || $password == '' || $device_id == ''){
    echo json_encode([
        "success" => false,
        "message" => "Data tidak lengkap"
    ]);
    exit;
}

/// AMBIL USER
$data = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($data);

if(!$user){
    echo json_encode([
        "success" => false,
        "message" => "User tidak ditemukan"
    ]);
    exit;
}

/// CEK PASSWORD (SUPPORT HASH & NON HASH)
if(
    $user['password'] != $password &&
    !password_verify($password, $user['password'])
){
    echo json_encode([
        "success" => false,
        "message" => "Password salah"
    ]);
    exit;
}

/// 🔑 BUAT TOKEN BARU
$token = md5(uniqid());

/// 🔥 FORCE LOGIN (GANTI DEVICE + TOKEN)
mysqli_query($conn, "
    UPDATE users 
    SET device_id='$device_id', login_token='$token'
    WHERE id='".$user['id']."'
");

echo json_encode([
    "success" => true,
    "nama" => $user['nama'],
    "role" => $user['role'],
    "token" => $token
]);