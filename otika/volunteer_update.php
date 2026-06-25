<?php
include('./include/connection.php');
include('./include/header.php');
include('./include/sidebar.php');
$uid = $_GET['upid'];
$sql = "SELECT * FROM `volunteer` WHERE `volunteer_id`='$uid'";
$run = mysqli_query($conn, $sql);
$fet = mysqli_fetch_assoc($run);
?>
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card">

                        <form id="form1" method="POST" enctype="multipart/form-data">

                            <div class="card-header">
                                <legend> Update Volunteer
                                </legend>
                            </div>
                            <div class="card-body">
                                <!-- yehan per ek input deni hy type hidden ky sath .us ki value men id fetch kerwani hy. -->
                                <input type="hidden" name="vlntr_id" value="<?php echo $fet['volunteer_id'] ?>">
                                <div class="form-group">
                                    <label>First Name</label>
                                    <input type="text" class="form-control" name="fname"
                                        value="<?php echo $fet['volunteer_fname'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>Last Name</label>
                                    <input type="text" class="form-control" name="lname"
                                        value="<?php echo $fet['volunteer_lname'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="email" class="form-control" name="email"
                                        value="<?php echo $fet['volunteer_email'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>DOB</label>
                                    <input type="date" class="form-control" name="dob"
                                        value="<?php echo $fet['volunteer_dob'] ?>">
                                </div>

                                <div>
                                    <label for="">Gender</label>
                                </div>
                                <?php
                                $gender = $fet['volunteer_gender'];
                                if ($gender == "Male") {
                                    $male = "checked";
                                } elseif ($gender == "Female") {
                                    $female = "checked";
                                } elseif ($gender == "Other") {
                                    $other = "checked";
                                }
                                ?>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" <?php echo @$male ?> type="radio" name="gender"
                                        id="inlineRadio1" value="Male">
                                    <label class="form-check-label" for="inlineRadio1">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" <?php echo @$female ?> name="gender"
                                        id="inlineRadio2" value="Female">
                                    <label class="form-check-label" for="inlineRadio2">Female</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" <?php echo @$other ?>
                                        id="inlineRadio3" value="Other">
                                    <label class="form-check-label" for="inlineRadio3">Other</label>
                                </div>


                                <div class="form-group">
                                    <label>Phone</label>
                                    <input type="text" class="form-control" name="phone"
                                        value="<?php echo $fet['volunteer_phone'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>City</label>
                                    <input type="text" class="form-control" name="city"
                                        value="<?php echo $fet['volunteer_city'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>Type Of Occasions</label>
                                    <input type="text" class="form-control" name="occasions"
                                        value="<?php echo $fet['volunteer_occasions'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>Experience</label>
                                    <?php
                                    $exp = $fet['volunteer_exp'];
                                    if ($exp == "One") {
                                        $one = "checked";
                                    } elseif ($exp == "Two") {
                                        $two = "checked";
                                    } elseif ($exp == "Three") {
                                        $three = "checked";
                                    }
                                    ?>
                                    <select class="form-control" aria-label="Default select example" name="exp">
                                        <option selected><?php echo $fet['volunteer_exp'] ?> </option>
                                        <option <?php echo @$one ?>>One Year</option>
                                        <option <?php echo @$two ?>>Two Year</option>
                                        <option <?php echo @$three ?>>Three Year</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Achievements</label>
                                    <input type="text" class="form-control" name="achi"
                                        value="<?php echo $fet['volunteer_achiv'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>Skills</label>
                                    <input type="text" class="form-control" name="skills"
                                        value="<?php echo $fet['volunteer_skills'] ?>">
                                </div>


                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" class="form-control" name="pass"
                                        value="<?php echo $fet['volunteer_pass'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>Confirm Password</label>
                                    <input type="password" class="form-control" name="cpass"
                                        value="<?php echo $fet['volunteer_cpass'] ?>">
                                </div>


                                <div class="form-group mb-0">
                                    <label>Address</label>
                                    <textarea class="form-control" required="" name="address"
                                        value="<?php echo $fet['volunteer_address'] ?>">
                        <?php echo $fet['volunteer_address'] ?>
                        </textarea>
                                </div>

                                <div>
                                    <img src="<?php echo './images/' . $fet['volunteer_img'] ?>" width="100px">
                                </div>

                                <div class="form-group">
                                    <label>Choose Image</label>

                                    <input type="file" class="form-control" name="image">
                                </div>


                            </div>
                            <div class="card-footer text-right">
                                <button id="btn-update" type="submit" class="btn btn-primary"
                                    name="update">Update</button>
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

<script>
    $(document).ready(function() {
        $("#btn-update").on("click", function(e) {
            // alert(e);
            e.preventDefault();
            var formData = new FormData(form1);
            // alert(form1);
            $.ajax({
                url: "./ajax-img/vlntr-update.php",
                method: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(res) {
                    alert(res);
                    if (res == 1) {
                        alert("Volunteer Update");
                        window.location.href = "./volunteer_table.php";
                    } else if (res == 2) {
                        alert("Volunteer Not Update");
                        window.location.href = "./volunteer_table.php";
                    } else if (res == 3) {
                        alert("Volunteer Update With old Picture");
                        window.location.href = "./volunteer_table.php";
                    } else {
                        alert("Volunteer Not Update With old picture");
                        window.location.href = "./volunteer_table.php";
                    }
                }
            })
        })
    })
</script>