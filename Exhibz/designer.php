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
   $ordered=mysqli_real_escape_string($conn,$_POST['ordered']);
   $descrip=mysqli_real_escape_string($conn,$_POST['descrip']);
   $company=mysqli_real_escape_string($conn,$_POST['company']);
   $color=mysqli_real_escape_string($conn,$_POST['color']);
   $tools=mysqli_real_escape_string($conn,$_POST['tools']);
   $written=mysqli_real_escape_string($conn,$_POST['written']);
   $number=mysqli_real_escape_string($conn,$_POST['number']);
   $pass=mysqli_real_escape_string($conn,$_POST['pass']);
   $cpass=mysqli_real_escape_string($conn,$_POST['cpass']);
   $address=mysqli_real_escape_string($conn,$_POST['address']);
   $image=$_FILES['image']['name'];
 
   $exe=strtolower(pathinfo($image,PATHINFO_EXTENSION));
         $arr=array("png","jpg","jpeg");
         if(in_array($exe,$arr)){
             $picname=rand(1,99999);
             $pic=$picname.".".$exe;
             $msg="right";
         }else{
             $msg="not right";
         }
         if($msg=="right"){
           move_uploaded_file($_FILES['image']['tmp_name'],'../otika/images/'.$pic);
       }
       if($msg=="right"){
       if($pass==$cpass){
   
 $sql="INSERT INTO `designer`(`designer_fname`, `designer_lname`, `designer_email`, `designer_dob`, `designer_gender`, `designer_phone`, `designer_city`, `designer_exp`, `designer_ordered`, `designer_descrip`, `designer_company`, `designer_color`, `designer_tools`, `designer_written`, `designer_number`, `designer_pass`, `designer_cpass`, `designer_address`,`designer_img`) VALUES ('$fname','$lname','$email','$dob','$gender','$phone','$city','$exp','$ordered','$descrip','$company','$color','$tools','$written','$number','$pass','$cpass','$address','$pic')";
          $run=mysqli_query($conn,$sql);
          if($run){
            $msg="Designer inn";
         //   $bsql="INSERT INTO `login`(`admin`, `admin_email`, `password`, `cpassword`, `admin_rol`) VALUES ('$fname','$email','$pass','$cpass','$title')";
         //   $brun=mysqli_query($conn,$bsql);
          }else{
           $msg="Designer Inserted";
          }
   }else{
      $msg="Password Not Matched";
   }
}
}
 
?>





<section class="ts-contact-form">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h2 class="section-title text-center">
                    Add Designer
                </h2>
            </div><!-- col end-->
        </div>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <form id="contact-form" class="contact-form" method="post" enctype="multipart/form-data">

                    <?php
            if(@$msg){
             echo $msg; 
            }
            
            ?>
                    <div class="error-container"></div>
                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <input class="form-control form-control-name" placeholder="First Name" name="fname"
                                    id="fname" type="text" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input class="form-control form-control-name" placeholder="Last Name" name="lname"
                                    id="lname" type="text" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input class="form-control form-control-subject" placeholder="Email" name="email"
                                    id="email" type="email" required>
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
                                <input class="form-check-input" type="radio" name="gender" id="flexRadioDefault1"
                                    value="Male" style="margin-left:20px">
                                <label class="form-check-label" for="flexRadioDefault1" style="margin-left:20px">
                                    Male
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gender" id="flexRadioDefault2"
                                    value="Female" style="margin-left:20px">
                                <label class="form-check-label" for="flexRadioDefault2" style="margin-left:20px">
                                    Female
                                </label>
                            </div>
                        </div>


                        <div class="col-md-6">
                            <div class="form-group">
                                <input class="form-control form-control-email" placeholder="Phone" name="phone"
                                    id="phone" type="text" required>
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
                                <input class="form-control form-control-email" placeholder="Experience" name="exp"
                                    id="exp" type="text" required>
                            </div>
                        </div>


                        <div class="col-md-6">
                            <div class="form-group">
                                <input class="form-control form-control-email" placeholder="Ordered Design Off"
                                    name="ordered" id="ordered" type="text" required>
                            </div>
                        </div>

                    </div>

                    <div class="form-group">
                        <textarea class="form-control form-control-message" name="descrip" id="descrip"
                            placeholder="Description" rows="6" required></textarea>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <input class="form-control form-control-email" placeholder="Company" name="company"
                                id="company" type="text" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <input class="form-control form-control-email" placeholder="Prefer Color" name="color"
                                id="color" type="color" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <input class="form-control form-control-email" placeholder="Tools Worked On" name="tools"
                                id="tools" type="text" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <input class="form-control form-control-email" placeholder="Written Content To Be Added"
                                name="written" id="written" type="text" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <input class="form-control form-control-email" placeholder="Number Of Designs" name="number"
                                id="number" type="text" required>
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
                            <input class="form-control form-control-email" placeholder="Confirm Password" name="cpass"
                                id="cpass" type="password" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <input class="form-control form-control-email" placeholder="Choose Image" name="image"
                                id="image" type="file" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <textarea class="form-control form-control-message" name="address" id="address"
                            placeholder="Address" rows="6" required></textarea>
                    </div>


                    <div class="text-center"><br>
                        <button class="btn" type="submit" name="register"> Send Message</button>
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