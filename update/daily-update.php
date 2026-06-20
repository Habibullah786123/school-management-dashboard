<?php

$conn = new mysqli('localhost','root','','collage');
$Id = $_GET['Id'];
$date =$_POST['date'];
$event =$_POST['event'];
    $discription =$_POST['discription'];
    $location =$_POST['location'];
        $participant = $_POST['participant'];
     $teacher =$_POST['teacher'];
     $notes =$_POST['notes'];
      $created =$_POST['created'];

$insert = $conn->query("UPDATE dailydiry SET date='$date' , event='$event', discription='$discription'
,location='$location', participant='$participant',teacher='$teacher',notes='$notes',created='$created' WHERE id='$Id'");

header("location: ../charts.php");
?>