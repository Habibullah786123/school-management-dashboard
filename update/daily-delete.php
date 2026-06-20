<?php
$conn = new mysqli("localhost","root","","collage");
$Id = $_GET['id'];
$delete = $conn->query("DELETE FROM dailydiry WHERE id='$Id'");
header("location: ../charts.php");

?>