<?php
include('../include/connection.php');
$uid = mysqli_real_escape_string($conn, $_POST['cate_id']);
$sql = "SELECT * FROM `category` WHERE `category_id`='$uid'";
$run = mysqli_query($conn, $sql);
$fet = mysqli_fetch_assoc($run);
$category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
$description = mysqli_real_escape_string($conn, $_POST['description']);

$bsql = "UPDATE `category` SET `category_name`='$category_name',`category_description`='$description' WHERE `category_id`='$uid'";
$brun = mysqli_query($conn, $bsql);
if ($brun) {
    echo 1;
} else {
    echo 2;
}
