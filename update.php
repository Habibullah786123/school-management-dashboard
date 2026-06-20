<?php
$conn = new mysqli("localhost","root","","collage");
$id = $_GET['Id'];
$Name =$_POST['Name'];
$cast =$_POST['cast'];
    $email =$_POST['email'];
    $CNIC =$_POST['CNIC'];
        $father = $_POST['father'];
     $mobile_no =$_POST['mobile_no'];
     $country =$_POST['country'];
     $province =$_POST['province'];
     $city =$_POST['city'];
     $home_address =$_POST['home_address'];
     $p_address =$_POST['parmanent_address'];
     $gender =$_POST['gender'];
     
     $query = $conn->query("UPDATE addmition SET Name='$Name' , 
     cast='$cast' , email='$email',
     cnic='$CNIC',fathername ='$father',mobilenum='$mobile_no'
     ,country='$country' ,provine='$province' ,city='$city'
     ,homeadd='$home_address' ,padd='$p_address', 
     gander='$gender' WHERE Id='$id'");

header("location:index.php");
?>