<?php

$conn = new mysqli('localhost', 'root', '', 'collage');
    $id = $_GET['id'];
    $delete = $conn->query("DELETE FROM subjectinfo WHERE id='$id'");

    header("location: ../utilities-border.php");

?>
