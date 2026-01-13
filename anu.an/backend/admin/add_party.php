<?php
include("../config/db_connect.php");

if ($_POST) {
  $name = $_POST['party'];
  $leader = $_POST['leader'];

  mysqli_query($conn,
    "INSERT INTO parties(party_name, leader)
     VALUES('$name','$leader')");
}
?>

<form method="post">
  <input name="party" placeholder="Party Name">
  <input name="leader" placeholder="Leader">
  <button>Add Party</button>
</form>
