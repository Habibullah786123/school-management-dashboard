<?php

$conn = new mysqli("localhost","root","","collage");
	$id = $_GET['id'];
    $sql = $conn->query("DELETE FROM addmition WHERE Id='".$id."' ");
 	header("location:index.php");
?>