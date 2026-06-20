<?php

$conn = new mysqli('localhost', 'root', '', 'collage');
    $id = $_GET['id'];
    $delete = $conn->query("DELETE FROM teachers WHERE id='$id'");

    header ("location: ../utilities-color.php");

?>
