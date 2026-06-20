<?php

$conn = new mysqli('localhost','root','','collage');
$id =$_GET['Id'];
$name =$_POST['name'];
$code =$_POST['code'];
     $discription =$_POST['discription'];
   $departmentid =$_POST['departmentid'];
  $teacherid = $_POST['teacherid'];
   $from =$_POST['from'];
      $to =$_POST['to'];     
 
$insert = $conn->query("UPDATE subjectinfo SET name='$name', code='$code', description='$discription'
,department='$departmentid', teacherid='$teacherid',start_date='$from',end_date='$to' WHERE id='$id'");

header("location: ../utilities-border.php");
?>
