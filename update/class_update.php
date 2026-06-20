<?php

$conn = new mysqli('localhost','root','','collage');
$Id =$_GET['Id'];
$classid =$_POST['classid'];
$name =$_POST['name'];
 $location =$_POST['location'];
    $capacity =$_POST['capacity'];

$insert = $conn->query("UPDATE classinfo SET classId='$classid' , name='$name',location='$location',capacity='$capacity' WHERE id='$Id'");



header("location: ../cards.php");

?>