<?php
include('../include/connection.php');
// echo "hello";
$del = $_POST['delete'];

$sql = "DELETE FROM `city` WHERE `city_id`='$del'";
$run = mysqli_query($conn, $sql);
if ($run) {
    echo 1;
} else {
    echo 2;
}
