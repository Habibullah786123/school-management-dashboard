<?php
$conn = new mysqli('localhost', 'root' , '' , 'collage');
$Id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM results WHERE id='$Id'");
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
                    <h1>Results Info</h1>
                    <form method="post" action="result-update.php?Id=<?php echo $Id; ?>" >
                        <label for="Student Name">Student Name</label>
                        <input type="text" id="Student Name" placeholder="Student Name"  name="name" value="<?php echo $row['name']; ?>">
                        
                        <label for="Math Marks"></label>
                        <input type="number" id="Math Marks" placeholder="Math Marks"  name="math" value="<?php echo $row['math']; ?>">
                        
                        <label for="Science Marks">Science Marks</label>
                        <input type="number" id="Science Marks" placeholder="Science Marks"  name="science" value="<?php echo $row['science']; ?>">
            
                        <label for="English marks">English marks</label>
                        <input type="number" id="English marks" placeholder="English marks"  name="english" value="<?php echo $row['english']; ?>">
                        
                        <label for="Chemistry Marks">Chemistry Marks</label>
                        <input type="number" id="Chemistry Marks" placeholder="Chemistry Marks"  name="chemistry" value="<?php echo $row['chemistry']; ?>">
                       
                        <label for="Physics Marks">Physics Marks</label>
                        <input type="number" id="Physics Marks" placeholder="Physics Marks"  name="physics" value="<?php echo $row['physics']; ?>">
                                    
                        <input type="submit" value="save" name="save">
                    </form>
                </div>
</body>
</html>