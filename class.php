<?php

$conn = new mysqli('localhost','root','','collage');
if(isset($_POST['save'])){
$Id =$_POST['Id'];
$name =$_POST['name'];
 $location =$_POST['location'];
    $capacity =$_POST['capacity'];
}
$insert = $conn->query("INSERT INTO classinfo SET classId='$Id' , name='$name',location='$location',capacity='$capacity'");



header("location:cards.php");

?>