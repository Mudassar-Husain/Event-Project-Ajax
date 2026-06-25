<?php
include('./include/header.php');
include('./include/sidebar.php');

?>


<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card">

                        <form id="form1" method="POST" enctype="multipart/form-data">

                            <div class="card-header">
                                <legend>Add Designer</legend>
                            </div>
                            <div class="card-body">

                                <div class="form-group">
                                    <label>First Name</label>
                                    <input type="text" class="form-control" name="fname">
                                </div>

                                <div class="form-group">
                                    <label>Last Name</label>
                                    <input type="text" class="form-control" name="lname">
                                </div>

                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="email" class="form-control" name="email">
                                </div>

                                <div class="form-group">
                                    <label>DOB</label>
                                    <input type="date" class="form-control" name="dob">
                                </div>

                                <div>
                                    <label for="">Gender</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="inlineRadio1"
                                        value="Male">
                                    <label class="form-check-label" for="inlineRadio1">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="inlineRadio2"
                                        value="Female">
                                    <label class="form-check-label" for="inlineRadio2">Female</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="inlineRadio3"
                                        value="Other">
                                    <label class="form-check-label" for="inlineRadio3">Other</label>
                                </div>
                                <div class="form-group">
                                    <label>Phone</label>
                                    <input type="text" class="form-control" name="phone">
                                </div>

                                <div class="form-group">
                                    <label>City</label>
                                    <input type="text" class="form-control" name="city">
                                </div>

                                <div class="form-group">
                                    <label>Experience</label>
                                    <select class="form-control" aria-label="Default select example" name="exp">
                                        <option selected>Open this select menu</option>
                                        <option value="One">One</option>
                                        <option value="Two">Two</option>
                                        <option value="Three">Three</option>
                                    </select>

                                </div>

                                <div class="form-group">
                                    <label>Ordered Design Off</label>
                                    <select class="form-control" aria-label="Default select example" name="ordered">
                                        <option selected>Open this select menu</option>
                                        <option value="One">One</option>
                                        <option value="Two">Two</option>
                                        <option value="Three">Three</option>
                                    </select>

                                </div>

                                <div class="form-group">
                                    <label>Description</label>
                                    <input type="text" class="form-control" name="descrip">
                                </div>

                                <div class="form-group">
                                    <label>Company</label>
                                    <input type="text" class="form-control" name="company">
                                </div>

                                <div class="form-group">
                                    <label>Prefer Color</label>
                                    <input type="color" class="form-control" name="color">
                                </div>

                                <div class="form-group">
                                    <label>Tools Worked On</label>
                                    <input type="text" class="form-control" name="tools">
                                </div>

                                <div class="form-group">
                                    <label>written Content To Be Added</label>
                                    <input type="text" class="form-control" name="written">
                                </div>

                                <div class="form-group">
                                    <label>Number Of Designs</label>
                                    <input type="text" class="form-control" name="number">
                                </div>

                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" class="form-control" name="pass">
                                </div>

                                <div class="form-group">
                                    <label>Confirm Password</label>
                                    <input type="password" class="form-control" name="cpass">
                                </div>


                                <div class="form-group mb-0">
                                    <label>Address</label>
                                    <textarea class="form-control" required="" name="address"></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Choose Image</label>
                                    <input type="file" class="form-control" name="image">
                                </div>

                            </div>
                            <div class="card-footer text-right">
                                <button id="btn1" type="submit" class="btn btn-primary" name="register">Submit</button>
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

<!-- Ajax insert ka code. -->
<script>
$(document).ready(function() {
    $("#btn1").on("click", function(e) {

        e.preventDefault();
        var formdata = new FormData(form1);
        $.ajax({
            url: "./ajax-img/dsgnr-ajax.php",
            method: "POST",
            contentType: false,
            processData: false,
            data: formdata,
            success: function(res) {
                // alert(res);
                if (res = 1) {
                    alert("DATA HAS INSERT");
                    $("#form1").trigger("reset");
                } else {
                    alert("Not Inserted");
                }
            }
        })
    })
})
</script>