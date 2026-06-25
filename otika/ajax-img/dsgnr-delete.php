<?php
include('../include/connection.php');
$id = $_POST['delete'];
$sql = "SELECT * FROM `designer` WHERE `designer_id`='$id'";
$run = mysqli_query($conn, $sql);
$fet = mysqli_fetch_assoc($run);
$image = $fet['designer_img'];
if ($image) {
    unlink('../images/' . $image);
    $msg = "right";
} else {
    $msg = "Not right";
}

if ($msg == "right") {
    $dsql = "DELETE FROM `designer` WHERE `designer_id`='$id'";
    $drun = mysqli_query($conn, $dsql);
    if ($drun) {
        echo 1;
    } else {
        echo 2;
    }
}
