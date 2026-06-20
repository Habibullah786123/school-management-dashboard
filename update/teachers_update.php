<?php

$conn = new mysqli('localhost','root','','collage');
$id =$_GET['id'];
$name =$_POST['name'];
$lastname =$_POST['lastname'];
    $gander =$_POST['gander'];
    $birth =$_POST['birth'];
        $email = $_POST['email'];
     $phone =$_POST['phone'];
     $address =$_POST['address'];
      $joining =$_POST['joining'];
     $department =$_POST['department'];
     $qualification =$_POST['qualification'];
 
$insert = $conn->query("UPDATE teachers SET fname='$name' , lname='$lastname', gender='$gander'
,birth='$birth', email='$email',phone='$phone',address='$address',joining='$joining'
,department='$department',qualification='$qualification' WHERE id='$id'");

header ("location: ../utilities-color.php");

?>