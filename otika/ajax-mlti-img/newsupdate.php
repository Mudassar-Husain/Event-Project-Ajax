<?php
include('../include/connection.php');

$uid = mysqli_real_escape_string($conn, $_POST['id-number']);
$sql = "SELECT * FROM `news` WHERE `news_id`='$uid'";
$run = mysqli_query($conn, $sql);
$fet = mysqli_fetch_assoc($run);
$picture = $fet['news_img'];

$news_category = mysqli_real_escape_string($conn, $_POST['news_category']);
$news_title = mysqli_real_escape_string($conn, $_POST['news_title']);
$image = $_FILES['image']['name'];
$description = mysqli_real_escape_string($conn, $_POST['description']);
$status = mysqli_real_escape_string($conn, $_POST['status']);

if (!empty($image)) {
    foreach ($image as $pic) {
        $exe = strtolower(pathinfo($pic, PATHINFO_EXTENSION));
        $arr = array("png", "jpg", "jpeg");
        if (in_array($exe, $arr)) {
            $pic1 = rand(1, 99999);
            $pic2 = $pic1 . "." . $exe;
            $pics[] = $pic2;
            $msg = "right";
        } else {
            $msg = "not right";
            break;
        }
    }
}
if (@$msg == "right") {
    $pic3 = unserialize($picture);
    foreach ($pic3 as $pic4) {
        unlink('../images/' . $pic4);
    }
}
if (@$msg == "right") {
    $pic5 = serialize($pics);
    $sql = "UPDATE`news` SET `news_category`='$news_category',`news_title`='$news_title',`news_img`='$pic5',`news_description`='$description',`news_status`='$status' WHERE `news_id`='$uid'";
    $run = mysqli_query($conn, $sql);
    if ($run) {
        foreach ($pics as $key => $pic6) {
            move_uploaded_file($_FILES['image']['tmp_name'][$key], '../images/' . $pic6);
        }
        echo 1;
    } else {
        echo 2;
    }
} else {
    $old_pic = $picture;
    $bsql = "UPDATE`news` SET `news_category`='$news_category',`news_title`='$news_title',`news_img`='$old_pic',`news_description`='$description',`news_status`='$status' WHERE `news_id`='$uid'";

    $brun = mysqli_query($conn, $bsql);
    if ($brun) {
        echo 3;
    } else {
        echo 4;
    }
}
