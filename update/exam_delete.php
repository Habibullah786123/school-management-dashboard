<?php 
$conn = new mysqli("localhost","root","","collage");
$Id = $_GET['id'];
$delete = $conn->query("DELETE FROM exams WHERE id='$Id'");

header("location: ../utilities-animation.php");

?>

