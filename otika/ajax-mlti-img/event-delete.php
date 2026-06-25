<?php
include('../include/connection.php');

$del = $_POST['delete'];

$sql = "SELECT* FROM `event` WHERE `event_id`='$del'";
$run = mysqli_query($conn, $sql);
$fet = mysqli_fetch_assoc($run);
$photo = $fet['event_img'];
$pic = unserialize($photo);
foreach ($pic as $pix) {
    unlink('../images/' . $pix);
    $msg = "right";
}
if ($msg == "right") {
    $del = "DELETE FROM `event` WHERE `event_id` = '$del'";
    $brun = mysqli_query($conn, $del);
    if ($brun) {
        echo 1;
    } else {
        echo 2;
    }
}
