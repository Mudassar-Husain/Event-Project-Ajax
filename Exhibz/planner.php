<?php
include('./include/connection.php');
include('./include/header.php');

if(isset($_POST['register'])){
    $fname=mysqli_real_escape_string($conn,$_POST['fname']);
   $lname=mysqli_real_escape_string($conn,$_POST['lname']);
   $email=mysqli_real_escape_string($conn,$_POST['email']);
   $dob=mysqli_real_escape_string($conn,$_POST['dob']);
   $gender=mysqli_real_escape_string($conn,$_POST['gender']);
   $phone=mysqli_real_escape_string($conn,$_POST['phone']);
   $city=mysqli_real_escape_string($conn,$_POST['city']);
   $exp=mysqli_real_escape_string($conn,$_POST['exp']);
   $achi=mysqli_real_escape_string($conn,$_POST['achi']);
   $skills=mysqli_real_escape_string($conn,$_POST['skills']);
   $partners=mysqli_real_escape_string($conn,$_POST['partner']);
   $pass=mysqli_real_escape_string($conn,$_POST['pass']);
   $cpass=mysqli_real_escape_string($conn,$_POST['cpass']);
   $address=mysqli_real_escape_string($conn,$_POST['address']);
   
   $image=$_FILES['image']['name'];

   $exe=strtolower(pathinfo($image,PATHINFO_EXTENSION));
   $arr=array('jpg','png','jpeg','gif');
   if(in_array($exe,$arr)){
    $picname=rand(1,99999);
    $pic=$picname.".".$exe;
    $msg="right";
   }else{
    $msg="wrong";
   }
   if($msg=="right"){
    move_uploaded_file($_FILES['image']['tmp_name'],'../otika/images/'.$pic);
}
   
  
  $sql="INSERT INTO `planner`(`planner_fname`, `planner_lname`, `planner_email`, `planner_dob`, `planner_gender`, `planner_phone`, `planner_city`, `planner_experience`, `planner_achievments`, `planner_skills`, `planner_partners`, `planner_password`, `planner_cpassword`, `planner_address`,`planner_img`) VALUES ('$fname','$lname','$email','$dob','$gender','$phone','$city','$exp','$achi','$skills','$partners','$pass','$cpass','$address','$pic')";
        $run =mysqli_query($conn,$sql);
        // if($run){
        //  $bsql="INSERT INTO `login`(`admin`, `admin_email`, `password`, `cpassword`, `admin_rol`) VALUES ('$fname','$email','$pass','$cpass','$title')";
        //  $brun=mysqli_query($conn,$bsql);
        // }else{
        //   $msg="Data not Inserted";
  
        // }
    }

?>



<section class="ts-contact-form">
         <div class="container">
            <div class="row">
               <div class="col-lg-8 mx-auto">
                  <h2 class="section-title text-center">
                     Add Planner
                  </h2>
               </div><!-- col end-->
            </div>
            <div class="row">
               <div class="col-lg-8 mx-auto">
                  <form id="contact-form" class="contact-form"  method="post"
                  enctype="multipart/form-data">

                    <?php
            if(@$msg){
             echo $msg; 
            }
            
            ?>
                     <div class="error-container"></div>
                     <div class="row">
                        <div class="col-md-6">

                           <div class="form-group">
                              <input class="form-control form-control-name" placeholder="First Name" name="fname" id="fname"
                                 type="text" required>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group">
                              <input class="form-control form-control-name" placeholder="Last Name" name="lname" id="l-name"
                                 type="text" required>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group">
                              <input class="form-control form-control-subject" placeholder="Email" name="email" id="subject"
                              type="email" required>
                           </div>
                        </div>

                        <div class="col-md-6">
                           <div class="form-group">
                              <input class="form-control form-control-email" placeholder="DOB" name="dob" id="date"
                                 type="date" required>
                           </div>
                        </div>


                        <div class="col-md-6 gender ">
                           <div class="form-check">
  <input class="form-check-input" type="radio" name="gender" id="flexRadioDefault1" style="margin-left:20px">
  <label class="form-check-label" for="flexRadioDefault1" style="margin-left:20px">
    Male
  </label>
</div>
<div class="form-check">
  <input class="form-check-input" type="radio" name="gender" id="flexRadioDefault2" style="margin-left:20px">
  <label class="form-check-label" for="flexRadioDefault2" style="margin-left:20px">
    Female
  </label>
</div>
                        </div>


                        <div class="col-md-6">
                           <div class="form-group">
                              <input class="form-control form-control-email" placeholder="Phone" name="phone" id="phone"
                                 type="text" required>
                           </div>
                        </div>

                        <div class="col-md-6">
                           <div class="form-group">
                              <input class="form-control form-control-email" placeholder="City" name="city" id="city"
                                 type="text" required>
                           </div>
                        </div>

                        <div class="col-md-6">
                           <div class="form-group">
                              <input class="form-control form-control-email" placeholder="Experience" name="exp" id="exp"
                                 type="text" required>
                           </div>
                        </div>

                        <div class="col-md-6">
                           <div class="form-group">
                              <input class="form-control form-control-email" placeholder="Achievements" name="achi" id="achiv"
                                 type="text" required>
                           </div>
                        </div>

                        <div class="col-md-6">
                           <div class="form-group">
                              <input class="form-control form-control-email" placeholder="Skills" name="skills" id="skills"
                                 type="text" required>
                           </div>
                        </div>

                        <div class="col-md-6">
                           <div class="form-group">
                              <input class="form-control form-control-email" placeholder="Partners" name="partner" id="partner"
                                 type="text" required>
                           </div>
                        </div>

                        <div class="col-md-6">
                           <div class="form-group">
                              <input class="form-control form-control-email" placeholder="Password" name="pass" id="pass"
                                 type="password" required>
                           </div>
                        </div>

                        <div class="col-md-6 " >
                           <div class="form-group">
                              <input class="form-control form-control-email" placeholder="Confirm Password" name="cpass" id="cpass"
                                 type="password" required>
                           </div>
                        </div>

                        

                     </div>


                     <div class="form-group">
                        <textarea class="form-control form-control-message" name="address" id="address" placeholder="Address"
                           rows="4" required></textarea>
                     </div>

                     <div class="col-md-6 " >
                           <div class="form-group">
                              <input class="form-control form-control-email" placeholder="choose image" name="image" id="image"
                                 type="file" required>
                           </div>
                        </div>


                     <div class="text-center"><br>
                        <button class="btn" type="submit" name="register">Submit</button>
                     </div>
                  </form><!-- Contact form end -->
               </div>
            </div>
         </div>
         <div class="speaker-shap">
            <img class="shap1" src="images/shap/home_schedule_memphis2.png" alt="">
         </div>
		</section>

        <?php
include('./include/footer.php');
?>