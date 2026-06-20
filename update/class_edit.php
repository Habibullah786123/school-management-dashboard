<?php
$conn = new mysqli("localhost","root","","collage");

$Id = $_GET['id'];
$query = mysqli_query($conn,"SELECT * FROM classinfo WHERE id='$Id'");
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
    
                    <h1>Update class Info</h1>
                    <form method="post" action="class_update.php?Id=<?php echo $Id; ?>" >
                        <label for="Class room ID">Class room ID</label>
                        <input type="text"  placeholder="Class room ID" name="classid" value="<?php echo $row['classId']; ?>">
            
                        <label for="Classroom Name">Classroom Name</label>
                        <input type="text" id="Classroom Name" placeholder="Classroom Name" name="name" value="<?php echo $row['name']; ?>">
            
                        <label for="location">Location</label>
                        <input type="text" id="location" placeholder="Location" name="location" value="<?php echo $row['location']; ?>">
            
                        <label for="Capacity">Capacity</label>
                        <input type="number" id="Capacity" placeholder="Capacity" name="capacity" value="<?php echo $row['capacity']; ?>">
            
                        <input type="submit" value="save" name="save">
                    </form>
                </div>
</body>
</html>