<?php
$conn = new mysqli("localhost","root","","collage");
$id = $_GET['Id']; // Assuming you have a form field or parameter named 'id' for the record to update
    $Name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $principal = $_POST['principal'];
    $student = $_POST['students'];
    $Teacher = $_POST['Teachers'];
    $Courses = $_POST['Courses'];
    $faciliti = $_POST['faciliti'];
    $website = $_POST['website'];

    $query = $conn->query("UPDATE schoolinfo SET name='$Name', address='$address', phone='$phone', email='$email',
                                principel='$principal', students='$student', teachers='$Teacher', courses='$Courses', 
                                facilities='$faciliti', website='$website' WHERE Id='$id'");

   


header ("location: ../buttons.php");
?>
