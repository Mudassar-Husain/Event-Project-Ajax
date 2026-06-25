<?php
include('../include/connection.php');

$del = $_POST['delete'];

$sql = "SELECT * FROM `news` WHERE `news_id`='$del'";
$run = mysqli_query($conn, $sql);
$fet = mysqli_fetch_assoc($run);
$photo = $fet['news_img'];
$pic = unserialize($photo);
foreach ($pic as $pix) {
    unlink('../images/' . $pix);
    $msg = "right";
}
if ($msg == "right") {
    $del = "DELETE FROM `news` where `news_id` = '$del'";
    $brun = mysqli_query($conn, $del);

    if ($run) {
        echo 1;
    } else {
        echo 2;
    }
}
