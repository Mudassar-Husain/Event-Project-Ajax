<?php
include('../include/connection.php');

$uid = mysqli_real_escape_string($conn, $_POST['dsgnr_id']);
$sql = "SELECT * FROM `designer` WHERE `designer_id`='$uid'";
$run = mysqli_query($conn, $sql);
$fet = mysqli_fetch_assoc($run);
$picture = $fet['designer_img'];

$fname = mysqli_real_escape_string($conn, $_POST['fname']);
$lname = mysqli_real_escape_string($conn, $_POST['lname']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$dob = mysqli_real_escape_string($conn, $_POST['dob']);
$gender = mysqli_real_escape_string($conn, $_POST['gender']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$city = mysqli_real_escape_string($conn, $_POST['city']);
$exp = mysqli_real_escape_string($conn, $_POST['exp']);
$ordered = mysqli_real_escape_string($conn, $_POST['ordered']);
$descrip = mysqli_real_escape_string($conn, $_POST['descrip']);
$company = mysqli_real_escape_string($conn, $_POST['company']);
$color = mysqli_real_escape_string($conn, $_POST['color']);
$tools = mysqli_real_escape_string($conn, $_POST['tools']);
$written = mysqli_real_escape_string($conn, $_POST['written']);
$number = mysqli_real_escape_string($conn, $_POST['number']);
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
        $msg = "not right";
    }
}
if (@$msg == "right") {
    unlink('../images/' . $picture);
    $bsql = "UPDATE `designer` SET `designer_fname`='$fname',`designer_lname`='$lname',`designer_email`='$email',`designer_dob`='$dob',`designer_gender`='$gender',`designer_phone`='$phone',`designer_city`='$city',`designer_exp`='$exp',`designer_ordered`='$ordered',`designer_descrip`='$descrip',`designer_company`='$company',`designer_color`='$color',`designer_tools`='$tools',`designer_written`='$written',`designer_number`='$number',`designer_pass`='$pass',`designer_cpass`='$cpass',`designer_address`='$address',`designer_img`='$new_pic' WHERE `designer_id`='$uid'";
    $brun = mysqli_query($conn, $bsql);
    if ($brun) {
        // $msg = "Data Has Updated";
        move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $new_pic);
        echo 1;
    } else {
        // $msg = "Data Not Updated";
        // echo "<script>window.location.href='./designer_table.php'</script>";
        echo 2;
    }
} else {
    $old_pic = $picture;
    $bsql = "UPDATE `designer` SET `designer_fname`='$fname',`designer_lname`='$lname',`designer_email`='$email',`designer_dob`='$dob',`designer_gender`='$gender',`designer_phone`='$phone',`designer_city`='$city',`designer_exp`='$exp',`designer_ordered`='$ordered',`designer_descrip`='$descrip',`designer_company`='$company',`designer_color`='$color',`designer_tools`='$tools',`designer_written`='$written',`designer_number`='$number',`designer_pass`='$pass',`designer_cpass`='$cpass',`designer_address`='$address',`designer_img`='$new_pic' WHERE `designer_id`='$uid'";

    $brun = mysqli_query($conn, $bsql);
    if ($brun) {
        // $msg = "Data Has Update With old Picture";
        move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $old_pic);

        // header('Refresh:2,url=./designer_table.php');
        echo 3;
    } else {
        // $msg = "Data Not Update With old picture";
        // header('Refresh:2,url=./designer_table.php');
        echo 4;
    }
}
