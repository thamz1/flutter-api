<?php

include "koneksi.php";

$data = [];

$query = mysqli_query($conn, "
    SELECT username, latitude, longitude, last_update
    FROM users
    WHERE latitude IS NOT NULL AND longitude IS NOT NULL
");

while($row = mysqli_fetch_assoc($query)){
    $data[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $data
]);