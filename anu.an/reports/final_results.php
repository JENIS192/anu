<?php
include("../backend/config/db_connect.php");

$res = mysqli_query($conn,
"SELECT p.party_name, SUM(r.votes) AS total_votes
 FROM results r
 JOIN parties p ON p.id = r.party_id
 GROUP BY p.party_name");

while ($row = mysqli_fetch_assoc($res)) {
  echo $row['party_name']." - ".$row['total_votes']."<br>";
}
?>
