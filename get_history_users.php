<?php

include "koneksi.php";

$username = $_GET['username'];

$data = [];

$query = mysqli_query($conn, "
  SELECT latitude, longitude 
  FROM user_locations
  WHERE username='$username'
  ORDER BY created_at ASC
");

while($row = mysqli_fetch_assoc($query)){
  $data[] = $row;
}

echo json_encode([
  "success" => true,
  "data" => $data
]);