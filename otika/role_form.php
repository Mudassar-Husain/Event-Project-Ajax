<?php
include('./include/header.php');
include('./include/sidebar.php');
?>

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row justify-content-center">
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card">
                        <a href="./role_table.php" class="btn btn-primary">View Role</a>
                        <form id="in_form" method="POST">
                            <div class="card-header">

                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input type="text" class="form-control" name="name" required>
                                </div>
                                <div class="form-group mb-0">
                                    <label>Access</label>
                                    <select name="access" id="access" class="form-control">
                                        <option value="">Select Success</option>
                                        <option value="all">All</option>
                                        <option value="custom">Custom</option>
                                    </select>
                                </div>

                                <div style="display:none" class="role_access">
                                    <label for="">
                                        <input type="checkbox" value="category" name="role[]">
                                        Category
                                    </label> <br>
                                    <label for="">
                                        <input type="checkbox" value="planner" name="role[]">
                                        Planner
                                    </label> <br>
                                    <label for="">
                                        <input type="checkbox" value="designer" name="role[]">
                                        Designer
                                    </label> <br>
                                    <label for="">
                                        <input type="checkbox" value="volunteer" name="role[]">
                                        Volunteer
                                    </label> <br>
                                    <label for="">
                                        <input type="checkbox" value="venue" name="role[]">
                                        Venue
                                    </label> <br>
                                    <label for="">
                                        <input type="checkbox" value="news" name="role[]">
                                        News
                                    </label> <br>
                                    <label for="">
                                        <input type="checkbox" value="events" name="role[]">
                                        Events
                                    </label> <br>
                                    <label for="">
                                        <input type="checkbox" value="city" name="role[]">
                                        City
                                    </label> <br>
                                    <label for="">
                                        <input type="checkbox" value="booking" name="role[]">
                                        Booking
                                    </label> <br>
                                    <!-- <label for="">
                                        <input type="checkbox" value="user" name="role[]">
                                        User
                                    </label> <br> -->
                                </div>
                                <div class="card-footer text-right">
                                    <button id="btn1" class="btn btn-primary" name="register"
                                        type="submit">Submit</button>
                                </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- [javascript code] -->
    <div class="settingSidebar">
        <a href="javascript:void(0)" class="settingPanelToggle"><i class="fa fa-spin fa-cog"></i>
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


<script>
$(document).ready(function() {
    $('#access').on('change', function(e) {
        e.preventDefault();
        if ($('#access').val() == "custom") {
            $('.role_access').show();
        } else {
            $('.role_access').hide();
        }
    })
})



// code for insert
$(document).ready(function() {
    $("#btn1").on("click", function(e) {
        e.preventDefault();
        var form = new FormData(in_form);
        $.ajax({
            url: './ajax-role/role-ajax.php',
            method: "POST",
            contentType: false,
            processData: false,
            data: form,
            success: function(res) {
                // alert(res);

                // Check response value strictly
                if (res == '1') {
                    alert("Data Insert");
                } else {
                    alert("Data Not Insert");
                }
            }
        })
    })
})
</script>