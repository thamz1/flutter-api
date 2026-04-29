<?php

header('Content-Type: application/json');
include "koneksi.php";

$username = $_POST['username'] ?? '';

if($username == ''){
    echo json_encode([
        "success" => false,
        "message" => "Username kosong"
    ]);
    exit;
}

/// 🔥 CLEAR DEVICE & TOKEN
mysqli_query($conn, "
    UPDATE users 
    SET device_id='', login_token=''
    WHERE username='$username'
");

echo json_encode([
    "success" => true,
    "message" => "Logout berhasil"
]);