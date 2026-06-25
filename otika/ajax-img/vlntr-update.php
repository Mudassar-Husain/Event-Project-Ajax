<?php
include('../include/connection.php');

$uid = mysqli_real_escape_string($conn, $_POST['vlntr_id']);
$sql = "SELECT * FROM `volunteer` WHERE `volunteer_id`='$uid'";
$run = mysqli_query($conn, $sql);
$fet = mysqli_fetch_assoc($run);
$picture = $fet['volunteer_img'];


$fname = mysqli_real_escape_string($conn, $_POST['fname']);
$lname = mysqli_real_escape_string($conn, $_POST['lname']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$dob = mysqli_real_escape_string($conn, $_POST['dob']);
$gender = mysqli_real_escape_string($conn, $_POST['gender']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$city = mysqli_real_escape_string($conn, $_POST['city']);
$occasions = mysqli_real_escape_string($conn, $_POST['occasions']);
$exp = mysqli_real_escape_string($conn, $_POST['exp']);
$achi = mysqli_real_escape_string($conn, $_POST['achi']);
$skills = mysqli_real_escape_string($conn, $_POST['skills']);
$pass = mysqli_real_escape_string($conn, $_POST['pass']);
$cpass = mysqli_real_escape_string($conn, $_POST['cpass']);
$address = mysqli_real_escape_string($conn, $_POST['address']);
$img = $_FILES['image']['name'];
if (!empty($img)) {
    $exe = strtolower(pathinfo($img, PATHINFO_EXTENSION));
    $arr = array("png", "jpg", "jpeg");
    if (in_array($exe, $arr)) {
        $pic = rand(1, 99999);
        $new_pic = $pic . "." . $exe;
        $msg = "right";
    } else {
        $msg = "wrong";
    }
}

if (@$msg == "right") {
    unlink('../images/' . $picture);
    $bsql = "UPDATE `volunteer` SET `volunteer_fname`='$fname',`volunteer_lname`='$lname',`volunteer_email`='$email',`volunteer_dob`='$dob',`volunteer_gender`='$gender',`volunteer_phone`='$phone',`volunteer_city`='$city',`volunteer_exp`='$exp',`volunteer_achiv`='$achi',`volunteer_skills`='$skills',`volunteer_pass`='$pass',`volunteer_cpass`='$cpass',`volunteer_address`='$address',`volunteer_img`='$new_pic' WHERE `volunteer_id`='$uid'";
    $brun = mysqli_query($conn, $bsql);
    if ($brun) {
        // $msg = "Data Has Updated";
        move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $new_pic);
        // echo "<script>window.location.href='./volunteer_table.php'</script>";
        echo 1;
    } else {
        // $msg = "Data Not Update";
        // echo "<script>window.location.href='./volunteer_table.php'</script>";
        echo 2;
    }
} else {
    $old_pic = $picture;
    $bsql = "UPDATE `volunteer` SET `volunteer_fname`='$fname',`volunteer_lname`='$lname',`volunteer_email`='$email',`volunteer_dob`='$dob',`volunteer_gender`='$gender',`volunteer_phone`='$phone',`volunteer_city`='$city',`volunteer_exp`='$exp',`volunteer_achiv`='$achi',`volunteer_skills`='$skills',`volunteer_pass`='$pass',`volunteer_cpass`='$cpass',`volunteer_address`='$address',`volunteer_img`='$old_pic' WHERE `volunteer_id`='$uid'";
    $brun = mysqli_query($conn, $bsql);
    if ($brun) {
        // $msg = "data has update with old picture";
        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            '../images/' . $old_pic
        );

        // header('Refresh:2,url=./volunteer_table.php');
        echo 3;
    } else {
        // $msg = "Data Not Update With old picture";
        // header('Refresh:2,url=./volunteer_table.php/');
        echo 4;
    }
}
