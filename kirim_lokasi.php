<?php
include 'koneksi.php';

header('Content-Type: application/json');

// ambil data dari POST
$username = $_POST['username'] ?? '';
$lat      = $_POST['lat'] ?? '';
$lng      = $_POST['lng'] ?? '';

// validasi
if ($username == '' || $lat == '' || $lng == '') {
    echo json_encode([
        "success" => false,
        "message" => "data tidak lengkap"
    ]);
    exit;
}

// 🔥 1. SIMPAN KE HISTORI (BARU)
mysqli_query($conn, "
    INSERT INTO user_locations (username, latitude, longitude)
    VALUES ('$username', '$lat', '$lng')
");

// 🔥 2. UPDATE POSISI TERAKHIR (PUNYA KAMU)
$query = mysqli_query($conn, "
    UPDATE users 
    SET latitude = '$lat',
        longitude = '$lng',
        last_update = NOW()
    WHERE username = '$username'
");

// cek hasil
if ($query) {

    $affected = mysqli_affected_rows($conn);

    echo json_encode([
        "success" => true,
        "affected_rows" => $affected,
        "username" => $username,
        "lat" => $lat,
        "lng" => $lng
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => mysqli_error($conn)
    ]);
}