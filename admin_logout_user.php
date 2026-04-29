<?php
include "koneksi.php";

$id = $_POST['id'] ?? '';
$admin = $_POST['admin'] ?? 'system';

if($id == ''){
  echo json_encode([
    "success"=>false,
    "message"=>"ID kosong"
  ]);
  exit;
}

/// update user
$query = mysqli_query($conn, "
  UPDATE users 
  SET 
    device_id = NULL,
    login_token = NULL,
    is_active = 1
  WHERE id = '$id'
");

if($query){

  /// simpan history logout
  mysqli_query($conn, "
    INSERT INTO history_expired 
    (user_id, expired_lama, expired_baru, diubah_oleh)
    VALUES ('$id', NULL, NULL, '$admin - logout')
  ");

  echo json_encode([
    "success"=>true,
    "message"=>"User berhasil di logout"
  ]);

}else{
  echo json_encode([
    "success"=>false,
    "message"=>"Gagal logout",
    "error"=>mysqli_error($conn)
  ]);
}