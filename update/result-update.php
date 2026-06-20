<?php

$conn = new mysqli('localhost','root','','collage');
$Id =$_GET['Id'];
$name =$_POST['name'];
$math =$_POST['math'];
    $science =$_POST['science'];
    $english =$_POST['english'];
     $chemistry =$_POST['chemistry'];
     $physics = $_POST['physics'];
 
$insert = $conn->query("UPDATE results SET name='$name' , math='$math', science='$science'
,english='$english',chemistry='$chemistry', physics='$physics' WHERE id='$Id'");
 
header("location: ../utilities-other.php");


?>