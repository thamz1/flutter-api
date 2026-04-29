<?php

include "koneksi.php";

$id = $_POST['id'];
$role = $_POST['role'];

$query = mysqli_query($conn,"
UPDATE users SET role='$role'
WHERE id='$id'
");

if($query){

  echo json_encode([
    "success"=>true
  ]);

}else{

  echo json_encode([
    "success"=>false
  ]);

}

?>