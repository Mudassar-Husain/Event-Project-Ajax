<?php
include('./include/connection.php');
include('./include/header.php');
$plan=$_GET['upid'];
$sql="SELECT *FROM `planner` WHERE `planner_id`='$plan'";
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
                            <?php echo $row['planner_id']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>First Name</span>
                            <?php echo $row['planner_fname']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Last Name</span>
                            <?php echo $row['planner_lname']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:15px;">
                            <span>Email</span>
                            <?php echo $row['planner_email']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>DOB</span>
                            <?php echo $row['planner_dob']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Gender</span>
                            <?php echo $row['planner_gender']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Phone</span>
                            <?php echo $row['planner_phone']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>City</span>
                            <?php echo $row['planner_city']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Experience</span>
                            <?php echo $row['planner_experience']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Achievement</span>

                            <?php echo $row['planner_achievments']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Skills</span>

                            <?php echo $row['planner_skills']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Partners</span>

                            <?php echo $row['planner_partners']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Password</span>

                            <?php echo $row['planner_password']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Confirm Pasword</span>

                            <?php echo $row['planner_cpassword']?>
                        </div>
                    </div>

                    <div class="col-4 ts-schedule-content">
                        <div class="column-title" style="font-size:20px;">
                            <span>Address</span>

                            <?php echo $row['planner_address']?>
                        </div>
                    </div>

                </div>


            </div>
            <div class="col-6 ts-schedule-info mb-70">

                <img class="schedule-slot-speakers" src="<?php echo '../otika/images/'.$row['planner_img']?>">

            </div>
        </div>


        <div class="text-center"><br>
            <a href="./spacific_book.php?upid=<?php echo $row['planner_id']?>"><button class="btn" type="submit">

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