<?php
include('../include/connection.php');


$name = strtolower(mysqli_real_escape_string($conn, $_POST['name']));
$access = strtolower(mysqli_real_escape_string($conn, $_POST['access']));

if ($access == "custom") {
    $role = $_POST['role'];
    $roles = serialize($role);
} else {
    $roles = serialize([]);
}

// $sql = "SELECT * FROM `role` WHERE  `name`='$name'";
// $run = mysqli_query($conn, $sql);
// if (mysqli_num_rows($run) > 0) {
//     echo "This role name already exists";
// } else {
$bsql = "INSERT INTO `role` (`name`,`access`,`role`)VALUES('$name','$access','$roles')";
$brun = mysqli_query($conn, $bsql);
if ($brun) {
    echo 1;
} else {
    echo 2;
}
// }