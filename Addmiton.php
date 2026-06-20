<?php
$server = "localhost";
$user ="root";
$password ="";
$db = "collage";
$conn = new mysqli($server , $user ,$password ,$db);
if(isset($_POST['save'])){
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
} 
$insert = $conn->query("INSERT into addmition SET Name='$Name' , cast='$cast' , email='$email',cnic='$CNIC',
 fathername ='$father'
  ,mobilenum='$mobile_no' 
 ,country='$country' ,provine='$province' ,city='$city'
 ,homeadd='$home_address' ,padd='$p_address', gander='$gender'  ");

header("location:index.php");
?>