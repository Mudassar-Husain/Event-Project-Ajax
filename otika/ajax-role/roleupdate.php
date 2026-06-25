<?php
include('../include/connection.php');
$uid = mysqli_real_escape_string($conn, $_POST['role_id']);
$sql = "SELECT * FROM `role` WHERE `id`='$uid'";
$run = mysqli_query($conn, $sql);
$fet = mysqli_fetch_assoc($run);
$name = strtolower(mysqli_real_escape_string($conn, $_POST['name']));
$acc = strtolower(mysqli_real_escape_string($conn, $_POST['access']));

if ($acc == "custom") {
    $roles = $_POST['role'];
    $role = serialize($roles);
} else {
    $role = serialize([]);
}

$bsql = "UPDATE `role` SET `name`='$name' , `access` = '$acc' , `role` = '$role' WHERE `id`='$uid'";
$brun = mysqli_query($conn, $bsql);
if ($brun) {
    echo 1;
} else {
    echo 2;
}