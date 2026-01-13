<?php
include("../config/db_connect.php");

$sql = "SELECT party_name, leader FROM parties";
$res = mysqli_query($conn, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($res)) {
  $data[] = $row;
}

echo json_encode($data);
?>
