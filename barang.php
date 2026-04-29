<?php

include "koneksi.php";

$last = isset($_GET['last_update']) ? $_GET['last_update'] : '';

if($last != ""){

    $q = mysqli_query($conn,"
      SELECT * FROM barang 
      WHERE tgl_input > '$last'
    ");

}else{

    $q = mysqli_query($conn,"SELECT * FROM barang");
}

$data = [];

while($row = mysqli_fetch_assoc($q)){
    $data[] = $row;
}

echo json_encode([
    "success"=>true,
    "data"=>$data
]);