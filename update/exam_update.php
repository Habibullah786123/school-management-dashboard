<?php

$conn = new mysqli('localhost','root','','collage');
$Id =$_GET['Id'];
$date =$_POST['date'];
    $course =$_POST['course'];
    $subject =$_POST['subject'];
        $time = $_POST['time'];
     $room =$_POST['room'];
 
$insert = $conn->query("UPDATE exams SET date='$date' , course='$course'
,subject='$subject', time='$time',room='$room' WHERE id='$Id'");


header("location: ../utilities-animation.php");

?>