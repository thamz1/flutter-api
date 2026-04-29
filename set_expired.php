<?php
include "koneksi.php";

$id = $_POST['id'] ?? '';
$admin = $_POST['admin'] ?? 'system';
$expired_input = $_POST['expired_at'] ?? '';

if($id == '' || $expired_input == ''){
  echo json_encode([
    "success"=>false,
    "message"=>"Parameter tidak lengkap"
  ]);
  exit;
}

/// format tanggal aman
//$expired_baru = date('Y-m-d 23:59:59', strtotime($expired_input));
$expired_baru = date('Y-m-d 23:59:59', strtotime($expired_input));

/// ambil expired lama
$q = mysqli_query($conn, "SELECT expired_at FROM users WHERE id='$id'");

if(mysqli_num_rows($q) == 0){
  echo json_encode([
    "success"=>false,
    "message"=>"User tidak ditemukan"
  ]);
  exit;
}

$row = mysqli_fetch_assoc($q);
$expired_lama = $row['expired_at'];

/// update user
$update = mysqli_query($conn, "
  UPDATE users 
  SET expired_at='$expired_baru' 
  WHERE id='$id'
");

if($update){

  /// simpan history
  mysqli_query($conn, "
    INSERT INTO history_expired 
    (user_id, expired_lama, expired_baru, diubah_oleh)
    VALUES ('$id', '$expired_lama', '$expired_baru', '$admin')
  ");

  echo json_encode([
    "success"=>true,
    "message"=>"Expired berhasil diupdate"
  ]);

}else{

  echo json_encode([
    "success"=>false,
    "message"=>"Gagal update",
    "error"=>mysqli_error($conn)
  ]);
}