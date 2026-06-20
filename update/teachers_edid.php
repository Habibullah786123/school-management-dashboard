<?php
$conn = new mysqli("localhost","root","","collage");

$Id = $_GET['id'];
$query = mysqli_query($conn,"SELECT * FROM teachers WHERE id='$Id'");
 $row = mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="update.css">
    <title>Document</title>
</head>
<body>

<div class="container1">
                    <h1>Teachers Info</h1>
                    <form method="post" action="teachers_update.php?Id=<?php echo $Id; ?>" >
                        <label for="first_name">First Name</label>
                        <input type="text" id="First Name" placeholder="First Name" name="name" value="<?php echo $row['fname']; ?>">
            
                        <label for="Last Name">Last Name</label>
                        <input type="text" id="Last Name" placeholder="Last Name" name="lastname" value="<?php echo $row['lname']; ?>">
            
                        <label for="Gander">Gander</label>
                        <input type="text" id="Gander" placeholder="Gander" name="gander" value="<?php echo $row['gender']; ?>">
            
                        <label for="Dateofbirth">Date Of Birth</label>
                        <input type="date" id="Date Of Birth" placeholder="Date Of Birth" name="birth" value="<?php echo $row['birth']; ?>">
            
                        <label for="Email">Email</label>
                        <input type="email" id="Email" placeholder="Email" name="email" value="<?php echo $row['email']; ?>">
            
                        <label for="Phone Number">Phone Number</label>
                        <input type="number" id="Phone Number" placeholder="Phone Number" name="phone" value="<?php echo $row['phone']; ?>">
                        
                        <label for="Address">Address</label>
                        <input type="text" id="Address" placeholder="Address" name="address" value="<?php echo $row['address']; ?>">
            
                        <label for="JoiningDate">Joining Date</label>
                        <input type="date" id="Joining Date" placeholder="Joining Date" name="joining" value="<?php echo $row['joining']; ?>">
            
                        <label for="Department">Department</label>
                        <input type="text" id="Department" placeholder="Department" name="department" value="<?php echo $row['department']; ?>">
            
                        <label for="Qualification">Qualification</label>
                        <input type="text" id="Qualification" placeholder="Qualification" name="qualification" value="<?php echo $row['qualification']; ?>">
            
                        <input type="submit" value="save" name="save">
                    </form>
                </div>
</body>
</html>