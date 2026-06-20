<?php

$conn = new mysqli('localhost','root','','collage');
if(isset($_POST['save'])){
$name =$_POST['name'];
$math =$_POST['math'];
    $science =$_POST['science'];
    $english =$_POST['english'];
     $chemistry =$_POST['chemistry'];
     $physics = $_POST['physics'];}
 
$insert = $conn->query("INSERT INTO results SET name='$name' , math='$math', science='$science'
,english='$english',chemistry='$chemistry', physics='$physics'");



header("location:utilities-other.php");

?>