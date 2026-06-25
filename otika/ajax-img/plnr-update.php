<?php
include('../include/connection.php');

$uid = mysqli_real_escape_string($conn, $_POST['plnr_id']);
$sql = "SELECT * FROM `planner` WHERE `planner_id`='$uid'";
$run = mysqli_query($conn, $sql);
$fet = mysqli_fetch_assoc($run);
$picture = $fet['planner_img'];

$fname = mysqli_real_escape_string($conn, $_POST['fname']);
$lname = mysqli_real_escape_string($conn, $_POST['lname']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$dob = mysqli_real_escape_string($conn, $_POST['dob']);
$gender = mysqli_real_escape_string($conn, $_POST['gender']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$city = mysqli_real_escape_string($conn, $_POST['city']);
$exp = mysqli_real_escape_string($conn, $_POST['exp']);
$achi = mysqli_real_escape_string($conn, $_POST['achi']);
$skills = mysqli_real_escape_string($conn, $_POST['skills']);
$partners = mysqli_real_escape_string($conn, $_POST['partner']);
$pass = mysqli_real_escape_string($conn, $_POST['pass']);
$cpass = mysqli_real_escape_string($conn, $_POST['cpass']);
$address = mysqli_real_escape_string($conn, $_POST['address']);
$img = $_FILES['image']['name'];
if (!empty($img)) {
    $exe = strtolower(pathinfo($img, PATHINFO_EXTENSION));
    $arr = array("png", "jpg", "jpeg");
    if (in_array($exe, $arr)) {
        $pic = rand(1, 99999);
        $new_pic = $pic . '.' . $exe;
        $msg = "right";
    } else {
        $msg = "wrong";
    }
}


if (@$msg == "right") {
    unlink('../images/' . $picture);
    $bsql = "UPDATE `planner` SET `planner_fname`='$fname',`planner_lname`='$lname',`planner_email`='$email',`planner_dob`='$dob',`planner_gender`='$gender',`planner_phone`='$phone',`planner_city`='$city',`planner_experience`='$exp',`planner_achievments`='$achi',`planner_skills`='$skills',`planner_partners`='$partners',`planner_password`='$pass',`planner_cpassword`='$cpass',`planner_address`='$address',`planner_img`='$new_pic' WHERE `planner_id`='$uid'";
    $brun = mysqli_query($conn, $bsql);
    if ($brun) {
        // $msg = "Data Has Update";
        move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $new_pic);
        // echo "<script>window.location.href='./planner_table.php'</script>";
        echo 1;
    } else {
        // $msg = "Data Not Update";
        // echo "<script>window.location.href='./planner_table.php'</script>";
        echo 2;
    }
} else {
    $old_pic = $picture;
    $bsql = "UPDATE `planner` SET `planner_fname`='$fname',`planner_lname`='$lname',`planner_email`='$email',`planner_dob`='$dob',`planner_gender`='$gender',`planner_phone`='$phone',`planner_city`='$city',`planner_experience`='$exp',`planner_achievments`='$achi',`planner_skills`='$skills',`planner_partners`='$partners',`planner_password`='$pass',`planner_cpassword`='$cpass',`planner_address`='$address',`planner_img`='$old_pic' WHERE `planner_id`='$uid'";
    $brun = mysqli_query($conn, $bsql);
    if ($brun) {
        // $msg = "data has update with old picture";
        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            '../images/' . $old_pic
        );

        // echo "<script>window.location.href='./planner_table.php'</script>";

        echo 3;
    } else {
        // $msg = "Data Not Update With old picture";
        // header('Refresh:2,url=./planner_table.php');
        echo 4;
    }
}