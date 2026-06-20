<?php
$conn = new mysqli("localhost","root","","collage");

$Id = $_GET['id'];
$query = mysqli_query($conn,"SELECT * FROM exams WHERE id='$Id'");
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
                    <h1>Exams Info</h1>
                    <form method="post" action="exam_update.php?Id=<?php echo $Id; ?>" >
                        <label for="Exam Date">Exam Date</label>
                        <input type="date" id="Exam Date" placeholder="Exam Date"  name="date" value="<?php echo $row['date']; ?>">
                        
                        <label for="Course">Course</label>
                        <input type="text" id="Course" placeholder="Course" name="course" value="<?php echo $row['course']; ?>">
            
                        <label for="Subject">Subject</label>
                        <input type="text" id="Subject" placeholder="Subject" name="subject" value="<?php echo $row['subject']; ?>">
            
                        <label for="Time">Time</label>
                        <input type="time" id="Time" placeholder="Time" name="time" value="<?php echo $row['time']; ?>">
            
                        <label for="Room">Room</label>
                        <input type="number" id="Room" placeholder="Room" name="room" value="<?php echo $row['room']; ?>">
            
                        <input type="submit" value="save" name="save">
                    </form>
                </div>
</body>
</html>