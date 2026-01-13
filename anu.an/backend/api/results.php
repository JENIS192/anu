<?php
include("../config/db_connect.php");

$sql = "
SELECT c.name AS constituency,
p.party_name,
r.votes,
r.nota_votes
FROM results r
JOIN constituencies c ON c.id = r.constituency_id
JOIN parties p ON p.id = r.party_id
";

$res = mysqli_query($conn, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($res)) {
  $data[] = $row;
}

echo json_encode($data);
?>
