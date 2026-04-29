<?php

include "koneksi.php";

$username = $_POST['username'];
$token = $_POST['token'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND login_token='$token'");

if(mysqli_num_rows($query) > 0){
    echo json_encode([
        "success" => true,
        "message" => "Session valid"
    ]);
}else{
    echo json_encode([
        "success" => false,
        "message" => "Session expired"
    ]);
}
// include "koneksi.php";

// $data = [];

// $q = mysqli_query($conn,"SELECT * FROM upload_history ORDER BY id DESC");

// while($row = mysqli_fetch_assoc($q)){
//     $data[] = $row;
// }

// echo json_encode($data);