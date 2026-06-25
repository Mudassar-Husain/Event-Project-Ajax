<?php
include('../include/connection.php');
$venue_name = mysqli_real_escape_string($conn, $_POST['venue_name']);
$description = mysqli_real_escape_string($conn, $_POST['description']);

$sql = "INSERT INTO `venue` ( `venue_name`,`venue_description`) VALUES ('$venue_name','$description')";
$run = mysqli_query($conn, $sql);
if ($run) {
    echo 1;
} else {
    echo 2;
}