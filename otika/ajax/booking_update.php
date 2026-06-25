<?php
include('./include/connection.php');
include('./include/header.php');
include('./include/sidebar.php');
$uid = $_GET['upid'];
$sql = "SELECT * FROM `booking` WHERE `booking_id`='$uid'";
$run = mysqli_query($conn, $sql);
$fet = mysqli_fetch_assoc($run);
if (isset($_POST['register'])) {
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

    $sql = "UPDATE `booking` SET `booking_event`='$event',`booking_name`='$client',`booking_email`='$email',`booking_contact`='$contact',`booking_title`='$title',`booking_start_date`='$start_date',`booking_start_time`='$start_time',`booking_end_date`='$end_date',`booking_end_time`='$end_time',`booking_seats`='$seats',`booking_venue`='$venue',`booking_city`='$city',`booking_description`='$description',`booking_type`='$types' WHERE `booking_id`='$uid'";
    $run = mysqli_query($conn, $sql);
    if ($run) {
        $msg = "Data Has Updated";
        echo "<script>window.location.href='./booking_table.php'</script>";
    } else {
        $msg = "Data Not Updated";
        echo "<script>window.location.href='./booking_table.php'</script>";
    }
}
