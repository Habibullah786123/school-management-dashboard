<?php

$conn = new mysqli('localhost','root','','collage');
if(isset($_POST['save'])){
$date =$_POST['date'];
    $course =$_POST['course'];
    $subject =$_POST['subject'];
        $time = $_POST['time'];
     $room =$_POST['room'];}
 
$insert = $conn->query("INSERT INTO exams SET date='$date' , course='$course'
,subject='$subject', time='$time',room='$room'");



header("location:utilities-animation.php")
?>