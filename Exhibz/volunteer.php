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
   $occasions=mysqli_real_escape_string($conn,$_POST['occasions']);
   $exp=mysqli_real_escape_string($conn,$_POST['exp']);
   $achi=mysqli_real_escape_string($conn,$_POST['achi']);
   $skills=mysqli_real_escape_string($conn,$_POST['skills']);
   $pass=mysqli_real_escape_string($conn,$_POST['pass']);
   $cpass=mysqli_real_escape_string($conn,$_POST['cpass']);
   $address=mysqli_real_escape_string($conn,$_POST['address']);
   $title="volunteer";
   
 $sql="INSERT INTO `volunteer`( `volunteer_fname`, `volunteer_lname`, `volunteer_email`, `volunteer_dob`, `volunteer_gender`, `volunteer_phone`, `volunteer_city`, `volunteer_occasions`, `volunteer_exp`, `volunteer_achiv`, `volunteer_skills`, `volunteer_pass`, `volunteer_cpass`, `volunteer_address`) VALUES ('$fname','$lname','$email','$dob','$gender','$phone','$city','$occasions','$exp','$achi','$skills','$pass','$cpass','$address')";
          $run=mysqli_query($conn,$sql);
          if($run){
           $bsql="INSERT INTO `login`(`admin`, `admin_email`, `password`, `cpassword`, `admin_rol`) VALUES ('$fname','$email','$pass','$cpass','$title')";
        $brun=mysqli_query($conn,$bsql);
          }else{
           $msg="Data Not Inserted";
          }
   }
 
?>





<section class="ts-contact-form">
         <div class="container">
            <div class="row">
               <div class="col-lg-8 mx-auto">
                  <h2 class="section-title text-center">
                     Add Volunteer
                  </h2>
               </div><!-- col end-->
            </div>
            <div class="row">
               <div class="col-lg-8 mx-auto">
                  <form id="contact-form" class="contact-form" method="post">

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
                              <input class="form-control form-control-name" placeholder="Last Name" name="lname" id="lname"
                                 type="text" required>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group">
                              <input class="form-control form-control-subject" placeholder="Email" name="email" id="email" type="email"
                                 required>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group">
                              <input class="form-control form-control-email" placeholder="DOB" name="dob" id="dob"
                                 type="date" required>
                           </div>
                        </div>

                        <div class="col-md-6 gender">
                           <div class="form-check">
  <input class="form-check-input" type="radio" name="gender" id="flexRadioDefault1" style="margin-left:20px">
  <label class="form-check-label" for="flexRadioDefault1" style="margin-left:20px">
    Male
  </label>
</div>
<div class="form-check">
  <input class="form-check-input" type="radio" name="gender" id="flexRadioDefault2"  style="margin-left:20px">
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
                              <input class="form-control form-control-email" placeholder="Type Of Occasions" name="occasions" id="occasions"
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
                              <input class="form-control form-control-email" placeholder="Achievements" name="achi" id="achi"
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
                              <input class="form-control form-control-email" placeholder="Password" name="pass" id="pass"
                                 type="password" required>
                           </div>
                        </div>

                        <div class="col-md-6">
                           <div class="form-group">
                              <input class="form-control form-control-email" placeholder="Confirm Password" name="cpass" id="cpass"
                                 type="password" required>
                           </div>
                        </div>

                     </div>
                     <div class="form-group">
                        <textarea class="form-control form-control-message" name="address" id="address" placeholder="Address"
                           rows="6" required></textarea>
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