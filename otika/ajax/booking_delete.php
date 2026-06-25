<?php
include('../include/connection.php');

$del = $_POST['delete'];

$sql = "DELETE FROM `booking` WHERE `booking_id`='$del'";
$run = mysqli_query($conn, $sql);
if ($run) {
    echo 1;
} else {
    echo 2;
}