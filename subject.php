<?php

$conn = new mysqli('localhost','root','','collage');
if(isset($_POST['save'])){
$name =$_POST['name'];
$code =$_POST['code'];
     $discription =$_POST['discription'];
   $departmentid =$_POST['departmentid'];
  $teacherid = $_POST['teacherid'];
   $from =$_POST['from'];
      $to =$_POST['to'];     
 
$insert = $conn->query("INSERT INTO subjectinfo SET name='$name', code='$code', description='$discription'
,department='$departmentid', teacherid='$teacherid',start_date='$from',end_date='$to'");
}
header("location:utilities-border.php")
?>