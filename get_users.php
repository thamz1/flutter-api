<?php

include "koneksi.php";

$search = isset($_GET['search']) ? $_GET['search'] : '';

$query = mysqli_query($conn,"
SELECT id, username, email, tgl_daftar, expired_at
FROM users
WHERE username LIKE '%$search%' 
OR email LIKE '%$search%'
ORDER BY id DESC
");

$data = [];

while($row = mysqli_fetch_assoc($query)){
    $data[] = $row;
}

echo json_encode($data);

?>