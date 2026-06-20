<?php

$conn = new mysqli('localhost','root','','collage');
if(isset($_POST['save'])){
$Name =$_POST['name'];
$address =$_POST['address'];
    $phone =$_POST['phone'];
    $email =$_POST['email'];
        $principal = $_POST['principal'];
     $student =$_POST['students'];
     $Teacher =$_POST['Teachers'];
      $Courses =$_POST['Courses'];
     $faciliti =$_POST['faciliti'];
     $website =$_POST['website'];
 
$insert = $conn->query("INSERT INTO schoolinfo SET name='$Name' , address='$address', phone='$phone',email='$email',
 principel='$principal',students='$student',teachers='$Teacher',courses='$Courses',facilities='$faciliti',website='$website'");
 

}
header("location:buttons.php");
?>