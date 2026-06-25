<?php
include('../include/connection.php');
$city_name = mysqli_real_escape_string($conn, $_POST['city_name']);
$description = mysqli_real_escape_string($conn, $_POST['description']);

$sql = "INSERT INTO `city` ( `city_name`,`city_description`) VALUES ('$city_name','$description')";
$run = mysqli_query($conn, $sql);
if ($run) {
    echo 1;
} else {
    echo 2;
}
