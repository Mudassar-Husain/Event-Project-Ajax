<?php
include('../include/connection.php');


$uid = mysqli_real_escape_string($conn, $_POST['id']);

$sql = "SELECT * FROM `event` WHERE `event_id`='$uid'";
$run = mysqli_query($conn, $sql);
$fet = mysqli_fetch_assoc($run);
//multi img men unserialize kiy bagair ap kisi veriable ko fatch ni kerwa skti.
$picture = unserialize($fet['event_img']);
// echo "<pre>";
// print_r($picture);
// die();

$event_category = mysqli_real_escape_string($conn, $_POST['event_category']);
$event_title = mysqli_real_escape_string($conn, $_POST['event_title']);
$start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
$image = $_FILES['image']['name'];
$description = mysqli_real_escape_string($conn, $_POST['description']);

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
    $pic3 = $picture;
    foreach ($pic3 as $pic4) {
        unlink('../images/' . $pic4);
    }
}
if (@$msg == "right") {
    $pic5 = serialize($pics);
    $sql = "UPDATE `event` SET `event_category`='$event_category',`event_title`='$event_title',`event_start_date`='$start_date',`event_img`='$pic5',`event_description`='$description' WHERE `event_id`='$uid'";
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
    $bsql = "UPDATE `event` SET `event_category`='$event_category',`event_title`='$event_title',`event_start_date`='$start_date',`event_img`='$old_pic',`event_description`='$description' WHERE `event_id`='$uid'";

    $brun = mysqli_query($conn, $bsql);
    if ($brun) {

        move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $old_pic);


        echo 3;
    } else {

        echo 4;
    }
}
