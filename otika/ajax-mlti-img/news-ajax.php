<?php
include('../include/connection.php');



$news_category = mysqli_real_escape_string($conn, $_POST['news_category']);
$news_title = mysqli_real_escape_string($conn, $_POST['news_title']);
$image = $_FILES['image']['name'];
$description = mysqli_real_escape_string($conn, $_POST['description']);
$status = mysqli_real_escape_string($conn, $_POST['status']);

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
    $sql = "INSERT INTO `news`(`news_category`, `news_title`,`news_img`, `news_description`,`news_status`) VALUES ('$news_category','$news_title','$pic4','$description','$status')";
    $run = mysqli_query($conn, $sql);
    if ($run) {
        //   $msg="Data Has Inserted";
        echo 1;
    } else {
        //   $msg="Data Not Inserted";
        echo 2;
    }
}
