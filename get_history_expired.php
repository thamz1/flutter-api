<?php
include "koneksi.php";

$q = mysqli_query($conn,"
SELECT h.*, u.username 
FROM history_expired h
LEFT JOIN users u ON u.id = h.user_id
ORDER BY h.id DESC
");

$data = [];

while($row = mysqli_fetch_assoc($q)){
  $data[] = $row;
}

echo json_encode([
  "success"=>true,
  "data"=>$data
]);