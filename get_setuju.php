<?php
header('Content-Type: application/json');
include 'koneksi.php';

$username = $_POST['username'] ?? '';

if ($username == '') {
    echo json_encode([
        "success" => false,
        "message" => "username kosong",
        "setuju" => null
    ]);
    exit;
}

$query = mysqli_query($conn, "
    SELECT setuju 
    FROM users 
    WHERE username='$username'
");

$data = mysqli_fetch_assoc($query);

$setuju = $data['setuju'] ?? null;

echo json_encode([
    "success" => true,
    "setuju" => $setuju   // bisa NULL
]);