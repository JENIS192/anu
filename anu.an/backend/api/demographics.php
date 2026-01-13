<?php
include("../config/db_connect.php");

$sql = "
SELECT c.name,
d.male_voters,
d.female_voters,
d.youth_voters
FROM demographics d
JOIN constituencies c ON c.id = d.constituency_id
";

$res = mysqli_query($conn, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($res)) {
  $data[] = $row;
}

echo json_encode($data);
?>
