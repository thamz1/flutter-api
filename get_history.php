<?php

include "koneksi.php";

$data = [];

$q = mysqli_query($conn,"SELECT * FROM upload_history ORDER BY id DESC");

while($row = mysqli_fetch_assoc($q)){
    $data[] = $row;
}

echo json_encode($data);