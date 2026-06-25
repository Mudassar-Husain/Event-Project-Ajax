<?php
include('../include/connection.php');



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

$title = "planner";
$image = $_FILES['image']['name'];

$exe = strtolower(pathinfo($image, PATHINFO_EXTENSION));
$arr = array('jpg', 'png', 'jpeg', 'gif');
if (in_array($exe, $arr)) {
    $picname = rand(1, 99999);
    $pic = $picname . "." . $exe;
    $msg = "right";
} else {
    $msg = "not right";
}
if ($msg == "right") {
    move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $pic);
}

$sql = "INSERT INTO `planner`(`planner_fname`, `planner_lname`, `planner_email`, `planner_dob`, `planner_gender`, `planner_phone`, `planner_city`, `planner_experience`, `planner_achievments`, `planner_skills`, `planner_partners`, `planner_password`, `planner_cpassword`, `planner_address`,`planner_img`) VALUES ('$fname','$lname','$email','$dob','$gender','$phone','$city','$exp','$achi','$skills','$partners','$pass','$cpass','$address','$pic')";
$run = mysqli_query($conn, $sql);
if ($run) {
    $bsql = "INSERT INTO `login`(`admin`, `admin_email`, `password`, `cpassword`, `admin_rol`) VALUES ('$fname','$email','$pass','$cpass','$title')";
    $brun = mysqli_query($conn, $bsql);
} else {
    $msg = "Data not Inserted";
}