<?php

include "koneksi.php";

$last = $_POST['last_update'];

$q = mysqli_query($conn,"
  SELECT MAX(tgl_input) as last_update FROM barang
");

$data = mysqli_fetch_assoc($q);

if($data['last_update'] > $last){
    echo json_encode([
        "update"=>true
    ]);
}else{
    echo json_encode([
        "update"=>false
    ]);
}