<?php
include('./include/connection.php');
include('./include/header.php');
?>


<section class="ts-schedule">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="section-title">
                    View Planner
                </h2>
            </div><!-- col end-->
        </div>
        <?php
                           $sql="SELECT *FROM `planner`";
                           $run=mysqli_query($conn,$sql);
                           while($row=mysqli_fetch_assoc($run)){
                            ?>
        <!-- r
        ow end-->
        <div class="row">
            <div class="col-lg-12">
                <div class="tab-content schedule-tabs">
                    <div role="tabpanel" class="tab-pane active" id="date3">

                        <div class="schedule-listing">
                            <div class="schedule-slot-time">
                                <span> 07.30 - 11.30 PM</span>
                                Workshop
                            </div>
                            <div class="schedule-slot-info">
                                <a href="#">
                                    <img class="schedule-slot-speakers"
                                        src="<?php echo '../otika/images/'.$row['planner_img']?>" alt="">
                                </a>
                                <div class="schedule-slot-info-content">
                                    <h3 class="schedule-slot-title">
                                        <?php echo $row['planner_fname']?>
                                        <strong><?php echo $row['planner_email']?></strong>
                                    </h3>
                                    <?php echo $row['planner_phone']?>
                                </div>





                                <!--Info
                                
                               content end -->

                            </div><!-- Slot info end -->
                        </div>
                        <div class="text-center"><br>
                            <a href="./planner_more.php?upid=<?php echo $row['planner_id']?>"><button class="btn"
                                    type="submit">

                                    More Infi</button>
                            </a>
                        </div>


                    </div>
                </div>
            </div>
        </div>
        <?php
                           }
                        ?>
    </div><!-- container end-->
    <div class="speaker-shap">
        <img class="shap2" src="images/shap/home_schedule_memphis1.png" alt="">
        <img class="shap1" src="images/shap/home_schedule_memphis2.png" alt="">
    </div>
</section>