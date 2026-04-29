<?php
header('Content-Type: application/json');
include 'koneksi.php';

$username = $_POST['username'] ?? '';

if ($username == '') {
    echo json_encode([
        "success" => false,
        "message" => "username kosong",
        "affected_rows" => 0
    ]);
    exit;
}

$query = mysqli_query($conn, "
    UPDATE users 
    SET setuju='Y' 
    WHERE username='$username'
");

$affected = mysqli_affected_rows($conn);

echo json_encode([
    "success" => $affected > 0,
    "affected_rows" => $affected
]);