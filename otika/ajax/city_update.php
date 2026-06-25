<?php
include('../include/connection.php');
$uid = mysqli_real_escape_string($conn, $_POST['city_id']);
$sql = "SELECT * FROM `city` WHERE `city_id`='$uid'";
$run = mysqli_query($conn, $sql);
$fet = mysqli_fetch_assoc($run);

$city_name = mysqli_real_escape_string($conn, $_POST['city_name']);
$description = mysqli_real_escape_string($conn, $_POST['description']);

$bsql = "UPDATE `city` SET `city_name`='$city_name',`city_description`='$description' WHERE `city_id`='$uid'";
$brun = mysqli_query($conn, $bsql);
if ($brun) {
    echo 1;
} else {
    echo 2;
}
