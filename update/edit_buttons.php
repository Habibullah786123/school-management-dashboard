<?php
$conn = new mysqli("localhost","root","","collage");

$Id = $_GET['id'];
$query = mysqli_query($conn,"SELECT * FROM schoolinfo WHERE id='$Id'");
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
    
<h3>Spark School</h3>
                    
    <div class="container1">
        <h1>Update School Info</h1>
        <form method="post" action="update_buttons.php?Id=<?php echo $Id; ?>">
            <label for="Schoolname">School Name</label>
            <input type="text"  placeholder="School Name" name="name" value="<?php echo $row['name']; ?>" >

            <label for="address">Address</label>
            <input type="text" id="address" placeholder="Address" name="address" value="<?php echo $row['address']; ?>" >

            <label for="Phone">Phone number</label>
            <input type="text" id="Phone" placeholder="Phone number" name="phone" value="<?php echo $row['phone']; ?>" >

            <label for="email">Email</label>
            <input type="email" id="email" placeholder="Email" name="email" value="<?php echo $row['email']; ?>" >

            <label for="Principal's name">Principal's name</label>
            <input type="text" id="Principal's name" placeholder="Principal's name" name="principal" value="<?php echo $row['principel']; ?>" >

            <label for="Number of students">Number of students</label>
            <input type="number" id="Number of students" placeholder="Number of students" name="students" value="<?php echo $row['students']; ?>" >
            
            <label for="Number of Teachers">Number of Teachers</label>
            <input type="number" id="Number of Teachers" placeholder="Number of Teachers" name="Teachers" value="<?php echo $row['teachers']; ?>" >

            <label for="Courses offered">Courses offered</label>
            <input type="text" id="Courses offered" placeholder="Courses offered" name="Courses" value="<?php echo $row['courses']; ?>" >
            
            <label for="Facilities available">Facilities available</label>
            <input type="text" id="Facilities available" placeholder="Facilities available" name="faciliti" value="<?php echo $row['facilities']; ?>" >
            
            <label for="Website URL">Website URL</label>
            <input type="text" id="Website URL" placeholder="Website URL" name="website" value="<?php echo $row['website']; ?>" >
            
            <input type="submit" name="update" value="Update">
        </form>
    </div>

    </body>
</html>