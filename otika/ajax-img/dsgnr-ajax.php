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
$title = "designer";
$image = $_FILES['image']['name'];

$exe = strtolower(pathinfo($image, PATHINFO_EXTENSION));
$arr = array("png", "jpg", "jpeg");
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

$sql = "INSERT INTO `designer`(`designer_fname`, `designer_lname`, `designer_email`, `designer_dob`, `designer_gender`, `designer_phone`, `designer_city`, `designer_exp`, `designer_ordered`, `designer_descrip`, `designer_company`, `designer_color`, `designer_tools`, `designer_written`, `designer_number`, `designer_pass`, `designer_cpass`, `designer_address`,`designer_img`) VALUES ('$fname','$lname','$email','$dob','$gender','$phone','$city','$exp','$ordered','$descrip','$company','$color','$tools','$written','$number','$pass','$cpass','$address','$pic')";
$run = mysqli_query($conn, $sql);
if ($run) {
    $bsql = "INSERT INTO `login`(`admin`, `admin_email`, `password`, `cpassword`, `admin_rol`) VALUES ('$fname','$email','$pass','$cpass','$title')";
    $brun = mysqli_query($conn, $bsql);
} else {
    $msg = "Designer Inserted";
}
