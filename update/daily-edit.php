<?php 
$conn = new mysqli('localhost','root','','collage');
$Id = $_GET['id'];
$query = mysqli_query($conn,"SELECT * FROM dailydiry WHERE id='$Id'");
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
        <h1>School Info</h1>
        <form method="post" action="daily-update.php?Id=<?php echo $Id; ?>" >
            <label for="Date">Date</label>
            <input type="date" id="Date" placeholder="Date"  name="date" value="<?php echo $row['date']; ?>">
            
            <label for="Event Title"></label>
            <input type="text" id="Event Title" placeholder="Event Title"  name="event" value="<?php echo $row['event']; ?>">

            <label for="Discription">Discription</label>
            <input type="text" id="discription" placeholder="Discription"  name="discription" value="<?php echo $row['discription']; ?>">
            
            <label for="Location">Location</label>
            <input type="text" id="Location" placeholder="Location"  name="location" value="<?php echo $row['location']; ?>">

            <label for="Participant">Participant</label>
            <input type="text" id="Participant" placeholder="Participant"  name="participant" value="<?php echo $row['participant']; ?>">
            
            <label for="Teacher In Charge">Teacher In Charge</label>
            <input type="text" id="Teacher In Charge" placeholder="Teacher In Charge"  name="teacher" value="<?php echo $row['teacher']; ?>">
            
            <label for="Note">Note</label>
            <input type="text" id="notes" placeholder="note"  name="notes" value="<?php echo $row['notes']; ?>">

            <label for="Created On">Created On</label>
            <input type="datetime" id="Created On" placeholder="Created On"  name="created" value="<?php echo $row['created']; ?>">
            
            
            <input type="submit" value="save" name="save">
        </form>
    </div>
</body>
</html>