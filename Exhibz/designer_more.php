<?php
include('./include/connection.php');
include('./include/header.php');
$plan=$_GET['upid'];
$sql="SELECT *FROM `designer` WHERE `designer_id`='$plan'";
$run=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($run);
   
?>

<section class="ts-schedule">
    <div class="container">
        <div class="row">

            <div class="col-lg-6">
                <div class="row">

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>ID</span>
                            <?php echo $row['designer_id']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>First Name</span>
                            <?php echo $row['designer_fname']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Last Name</span>
                            <?php echo $row['designer_lname']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:15px;">
                            <span>Email</span>
                            <?php echo $row['designer_email']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>DOB</span>
                            <?php echo $row['designer_dob']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Gender</span>
                            <?php echo $row['designer_gender']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Phone</span>
                            <?php echo $row['designer_phone']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>City</span>
                            <?php echo $row['designer_city']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Experience</span>
                            <?php echo $row['designer_exp']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Ordered</span>
                            <?php echo $row['designer_ordered']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Description</span>
                            <?php echo $row['designer_descrip']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Company</span>
                            <?php echo $row['designer_company']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Color</span>
                            <?php echo $row['designer_color']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Tools</span>
                            <?php echo $row['designer_tools']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Written</span>
                            <?php echo $row['designer_written']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Number</span>
                            <?php echo $row['designer_number']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Password</span>
                            <?php echo $row['designer_pass']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Confirm Password</span>
                            <?php echo $row['designer_cpass']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Address</span>
                            <?php echo $row['designer_address']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Title</span>
                            <?php echo $row['designer_title']?>
                        </div>
                    </div>
                </div>


            </div>
            <div class="col-6 ts-schedule-info mb-70">

                <img class="schedule-slot-speakers" src="<?php echo '../otika/images/'.$row['designer_img']?>">

            </div>
        </div>


        <div class="text-center"><br>
            <a href="./designer_book.php?upid=<?php echo $row['designer_id']?>"><button class="btn" type="submit">

                    Book Now</button>
            </a>
        </div>


    </div>
    </div>
    </div>
    </div>
</section>
<?php
include('./include/footer.php');
?>