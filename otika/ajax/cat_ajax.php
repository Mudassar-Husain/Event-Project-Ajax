<?php
include('../include/connection.php');
$category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
$description = mysqli_real_escape_string($conn, $_POST['description']);

$sql = "INSERT INTO `category` ( `category_name`,`category_description`) VALUES ('$category_name','$description')";
$run = mysqli_query($conn, $sql);
if ($run) {
  echo 1;
} else {
  echo 2;
}
