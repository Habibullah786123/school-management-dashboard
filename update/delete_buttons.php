<?php

$conn = new mysqli('localhost', 'root', '', 'collage');
    $id = $_GET['id'];
    $delete = $conn->query("DELETE FROM schoolinfo WHERE id='$id'");

    header ("location: ../buttons.php");

?>
