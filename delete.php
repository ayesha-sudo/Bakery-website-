<?php

include 'connection.php';

$id = $_GET['id'];
$del = "DELETE FROM users WHERE id = $id";
$execute = mysqli_query($conn, $del);
echo 'deleted';

?>
