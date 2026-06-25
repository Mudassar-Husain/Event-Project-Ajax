<?php
include('../include/connection.php');
$id = $_POST['delete'];
$sql = "SELECT * FROM `volunteer` WHERE `volunteer_id`='$id'";
$run = mysqli_query($conn, $sql);
$fet = mysqli_fetch_assoc($run);
$image = $fet['volunteer_img'];
if ($image) {
    unlink('../images/' . $image);
    $msg = "right";
} else {
    $msg = "Not right";
}

if ($msg == "right") {
    $dsql = "DELETE FROM `volunteer` WHERE `volunteer_id`='$id'";
    $drun = mysqli_query($conn, $dsql);
    if ($drun) {
        // echo "<script>alert('Data Has Deleted')</script>";
        // header('Location:./volunteer_table.php');
        echo 1;
    } else {
        // echo "<script>alert('Data Has Not Deleted')</script>";
        // header('Location:./volunteer_table.php');
        echo 2;
    }
}
