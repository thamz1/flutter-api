<?php

include "koneksi.php";

$nama = $_POST['nama'];
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

// $query = mysqli_query($conn,"INSERT INTO users(nama,username,email,password,role)
// VALUES('$nama','$username','$email','$password','user')");
$expired_at = date('Y-m-d H:i:s', strtotime('-1 day'));

$query = mysqli_query($conn,"
INSERT INTO users(nama,username,email,password,role,expired_at)
VALUES('$nama','$username','$email','$password','user','$expired_at')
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