<?php
include('../include/connection.php');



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
$title = "volunteer";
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

$sql = "INSERT INTO `volunteer`( `volunteer_fname`, `volunteer_lname`, `volunteer_email`, `volunteer_dob`, `volunteer_gender`, `volunteer_phone`, `volunteer_city`, `volunteer_occasions`, `volunteer_exp`, `volunteer_achiv`, `volunteer_skills`, `volunteer_pass`, `volunteer_cpass`, `volunteer_address`,`volunteer_img`) VALUES ('$fname','$lname','$email','$dob','$gender','$phone','$city','$occasions','$exp','$achi','$skills','$pass','$cpass','$address','$pic')";
$run = mysqli_query($conn, $sql);
if ($run) {
  $bsql = "INSERT INTO `login`(`admin`, `admin_email`, `password`, `cpassword`, `admin_rol`) VALUES ('$fname','$email','$pass','$cpass','$title')";
  $brun = mysqli_query($conn, $bsql);
} else {
  $msg = "Data Not Inserted";
}
