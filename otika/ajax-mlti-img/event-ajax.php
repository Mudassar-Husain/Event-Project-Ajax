<?php
include('../include/connection.php');



$event_category = mysqli_real_escape_string($conn, $_POST['event_category']);
$event_title = mysqli_real_escape_string($conn, $_POST['event_title']);
$start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
$image = $_FILES['image']['name'];

$description = mysqli_real_escape_string($conn, $_POST['description']);

//   Image Checking process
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
if ($msg == "right") {
    foreach ($pics as $key => $pic3) {
        move_uploaded_file($_FILES['image']['tmp_name'][$key], '../images/' . $pic3);
    }
}
if ($msg == "right") {
    $pic4 = serialize($pics);
    $sql = "INSERT INTO `event`(`event_category`, `event_title`, `event_start_date`, `event_img`, `event_description`) VALUES ('$event_category','$event_title','$start_date','$pic4','$description')";
    $run = mysqli_query($conn, $sql);
    if ($run) {
        // $msg = "Data Has Inserted";
        echo 1;
    } else {
        // $msg = "Data Not Inserted";
        echo 2;
    }
}
