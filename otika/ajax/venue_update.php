<?php
include('../include/connection.php');
$uid = mysqli_real_escape_string($conn, $_POST['venue_id']);
$sql = "SELECT * FROM `venue` WHERE `venue_id`='$uid'";
$run = mysqli_query($conn, $sql);
$fet = mysqli_fetch_assoc($run);

$venue_name = mysqli_real_escape_string($conn, $_POST['venue_name']);
$description = mysqli_real_escape_string($conn, $_POST['description']);

$bsql = "UPDATE `venue` SET `venue_name`='$venue_name',`venue_description`='$description' WHERE `venue_id`='$uid'";
$brun = mysqli_query($conn, $bsql);
if ($brun) {
    echo 1;
} else {
    echo 2;
}
