<?php
include('./include/connection.php');
include('./include/header.php');
include('./include/sidebar.php');

if(isset($_POST['register'])){
    $image=$_FILES['chanage_profile']['name'];
    $logo=$_FILES['chanage_logo']['name'];

    if(!empty($image)){
        $exe=strtolower(pathinfo($image,PATHINFO_EXTENSION));
        $arr=array('png','jpg','jpeg');
        if(in_array($exe,$arr)){
            $picname=rand(1,99999);
            $pics=$picname.".".$exe;
            $prof=$pics;
            
            unlink('./images/'.$prof);
            $sql="UPDATE `profile` SET `profile_chanage`='$prof'";
            $run=mysqli_query($conn,$sql);
            move_uploaded_file($_FILES['chanage_profile']['tmp_name'],'./images/'.$prof);
            $msg="updated";
        }
}
// insert
if(!empty($logo)){
    $exe=strtolower(pathinfo($logo,PATHINFO_EXTENSION));
        $arr=array('png','jpg','jpeg');
        if(in_array($exe,$arr)){
            $picname=rand(1,99999);
            $pics=$picname.".".$exe;
            $logos=$pics;
            
            unlink('./images/'.$logos);
            $sql="UPDATE `profile` SET `profile_logo`='$logos'";
            $run=mysqli_query($conn,$sql);
            move_uploaded_file($_FILES['chanage_logo']['tmp_name'],'./images/'.$logos);
            $msg="updated";
            // $sql="INSERT INTO `profile`(`profile_chanage`, `profile_logo`) VALUES ('$prof','$logos')";
            // $run=mysqli_query($conn,$sql);
            // if($run){
            //  $msg="Data Has Inserted";
            // }else{
            //  $msg="Data Not Inserted";
            // }
        }
}
}
?>

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card">

                        <form method="POST" enctype="multipart/form-data">
                            <?php
            if(@$msg){
             echo $msg; 
            }
            
            ?>
                            <div class="card-header">
                                <legend>Profile</legend>
                            </div>
                            <div class="card-body">

                                <div class="form-group">
                                    <label>Chanage Profile</label>
                                    <input type="file" class="form-control" name="chanage_profile">
                                </div>
                                <div class="form-group mb-0">
                                    <label>Chanage Logo</label>
                                    <input type="file" class="form-control" name="chanage_logo">
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <button class="btn btn-primary" name="register">Submit</button>
                            </div>
                        </form>
                    </div>

                </div>

            </div>
        </div>
    </section>


</div>
<?php
      include('./include/footer.php');
      ?>