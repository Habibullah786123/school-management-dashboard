<?php

$conn = new mysqli('localhost', 'root', '', 'collage');
    $id = $_GET['id'];
    $delete = $conn->query("DELETE FROM classinfo WHERE id='$id'");

    header ("location: ../cards.php");

?>
