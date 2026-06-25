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
                                <legend>Add Volunteer</legend>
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
                                    <input type="text" class="form-control" name="email">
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
                                    <label>Type Of Occasions (You Want To Volunteer)</label>
                                    <input type="text" class="form-control" name="occasions">
                                </div>

                                <div class="form-group">
                                    <label>Experience</label>

                                    <select class="form-control" aria-label="Default select example" name="exp">
                                        <option selected>Open this select menu</option>
                                        <option value="One Year">One Year</option>
                                        <option value="Two Year">Two Year</option>
                                        <option value="Three Year">Three Year</option>
                                    </select>

                                </div>

                                <div class="form-group">
                                    <label>Achievements</label>
                                    <input type="text" class="form-control" name="achi">
                                </div>

                                <div class="form-group">
                                    <label>Personal Skills</label>
                                    <input type="text" class="form-control" name="skills">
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
                                <button id="btn1" class="btn btn-primary" name="register">Submit</button>
                            </div>
                        </form>
                    </div>

                </div>

            </div>
        </div>
    </section>
    <!-- [javascript code] -->
    <div class="settingSidebar">
        <a href="javascript:void(0)" class="settingPanelToggle"> <i class="fa fa-spin fa-cog"></i>
        </a>
        <div class="settingSidebar-body ps-container ps-theme-default">
            <div class=" fade show active">
                <div class="setting-panel-header">Setting Panel
                </div>
                <div class="p-15 border-bottom">
                    <h6 class="font-medium m-b-10">Select Layout</h6>
                    <div class="selectgroup layout-color w-50">
                        <label class="selectgroup-item">
                            <input type="radio" name="value" value="1" class="selectgroup-input-radio select-layout"
                                checked>
                            <span class="selectgroup-button">Light</span>
                        </label>
                        <label class="selectgroup-item">
                            <input type="radio" name="value" value="2" class="selectgroup-input-radio select-layout">
                            <span class="selectgroup-button">Dark</span>
                        </label>
                    </div>
                </div>
                <div class="p-15 border-bottom">
                    <h6 class="font-medium m-b-10">Sidebar Color</h6>
                    <div class="selectgroup selectgroup-pills sidebar-color">
                        <label class="selectgroup-item">
                            <input type="radio" name="icon-input" value="1" class="selectgroup-input select-sidebar">
                            <span class="selectgroup-button selectgroup-button-icon" data-toggle="tooltip"
                                data-original-title="Light Sidebar"><i class="fas fa-sun"></i></span>
                        </label>
                        <label class="selectgroup-item">
                            <input type="radio" name="icon-input" value="2" class="selectgroup-input select-sidebar"
                                checked>
                            <span class="selectgroup-button selectgroup-button-icon" data-toggle="tooltip"
                                data-original-title="Dark Sidebar"><i class="fas fa-moon"></i></span>
                        </label>
                    </div>
                </div>
                <div class="p-15 border-bottom">
                    <h6 class="font-medium m-b-10">Color Theme</h6>
                    <div class="theme-setting-options">
                        <ul class="choose-theme list-unstyled mb-0">
                            <li title="white" class="active">
                                <div class="white"></div>
                            </li>
                            <li title="cyan">
                                <div class="cyan"></div>
                            </li>
                            <li title="black">
                                <div class="black"></div>
                            </li>
                            <li title="purple">
                                <div class="purple"></div>
                            </li>
                            <li title="orange">
                                <div class="orange"></div>
                            </li>
                            <li title="green">
                                <div class="green"></div>
                            </li>
                            <li title="red">
                                <div class="red"></div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="p-15 border-bottom">
                    <div class="theme-setting-options">
                        <label class="m-b-0">
                            <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input"
                                id="mini_sidebar_setting">
                            <span class="custom-switch-indicator"></span>
                            <span class="control-label p-l-10">Mini Sidebar</span>
                        </label>
                    </div>
                </div>
                <div class="p-15 border-bottom">
                    <div class="theme-setting-options">
                        <label class="m-b-0">
                            <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input"
                                id="sticky_header_setting">
                            <span class="custom-switch-indicator"></span>
                            <span class="control-label p-l-10">Sticky Header</span>
                        </label>
                    </div>
                </div>
                <div class="mt-4 mb-4 p-3 align-center rt-sidebar-last-ele">
                    <a href="#" class="btn btn-icon icon-left btn-primary btn-restore-theme">
                        <i class="fas fa-undo"></i> Restore Default
                    </a>
                </div>
            </div>
        </div>
    </div>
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
            url: "./ajax-img/vlntr-ajax.",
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