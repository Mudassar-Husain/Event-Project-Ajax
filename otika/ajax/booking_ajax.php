<?php
include('../include/connection.php');
$event = mysqli_real_escape_string($conn, $_POST['event']);
$client = mysqli_real_escape_string($conn, $_POST['client']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$contact = mysqli_real_escape_string($conn, $_POST['contact']);
$title = mysqli_real_escape_string($conn, $_POST['title']);
$start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
$start_time = mysqli_real_escape_string($conn, $_POST['start_time']);
$end_date = mysqli_real_escape_string($conn, $_POST['end_date']);
$end_time = mysqli_real_escape_string($conn, $_POST['end_time']);
$seats = mysqli_real_escape_string($conn, $_POST['seats']);
$venue = mysqli_real_escape_string($conn, $_POST['venue']);
$city = mysqli_real_escape_string($conn, $_POST['city']);
$description = mysqli_real_escape_string($conn, $_POST['description']);
$types = mysqli_real_escape_string($conn, $_POST['types']);

$sql = " INSERT INTO `booking`(`booking_event`, `booking_name`, `booking_email`, `booking_contact`, `booking_title`, `booking_start_date`, `booking_start_time`, `booking_end_date`, `booking_end_time`, `booking_seats`, `booking_venue`, `booking_city`, `booking_description`, `booking_type`) VALUES ('$event','$client','$email','$contact','$title','$start_date','$start_time','$end_date','$end_time','$seats','$venue','$city','$description','$types')";

$run = mysqli_query($conn, $sql);
if ($run) {
    echo 1;
} else {
    echo 2;
}