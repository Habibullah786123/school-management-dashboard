<?php
$conn = new mysqli("localhost","root","","collage");

$Id = $_GET['id'];
$query = mysqli_query($conn,"SELECT * FROM subjectinfo WHERE id='$Id'");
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
                    <h1>Subject Info</h1>
                    <form method="post" action="subject_update.php?Id=<?php echo $Id; ?>" >
                        <label for="Subject_name">Subject Name</label>
                        <input type="text"  placeholder="Subject Name" name="name" value="<?php echo $row['name']; ?>">
            
                        <label for="Subject Code">Subject Code</label>
                        <input type="text" id="Subject Code" placeholder="Subject Code" name="code" value="<?php echo $row['code']; ?>">
            
                        <label for="Discription">Discription</label>
                        <input type="text" id="Discription" placeholder="Discription" name="discription" value="<?php echo $row['description']; ?>">
            
                        <label for="Department_ID">Department ID</label>
                        <input type="text" id="Department ID" placeholder="Department ID" name="departmentid" value="<?php echo $row['department']; ?>">
                              
                        <label for="Teacher_id">Teacher ID</label>
                        <input type="text" id="Teacher ID" placeholder="Teacher ID" name="teacherid" value="<?php echo $row['teacherid']; ?>">
            
                        <label for="End to">From</label>
                        <input type="date" id="from" placeholder="From" name="from" value="<?php echo $row['start_date']; ?>">
            
                        <label for="Start Date">TO</label>
                        <input type="date" id="to" placeholder="TO" name="to" value="<?php echo $row['end_date']; ?>">
                        
                        <input type="submit" value="save" name="save">
                    </form>
                </div>
            
</body>
</html>