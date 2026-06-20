<?php
$conn = new mysqli('localhost', 'root','','collage');
$Id =$_GET['id'];
$delete = $conn->query("DELETE FROM results WHERE id='$Id'");
header("location: ../utilities-other.php");
?>