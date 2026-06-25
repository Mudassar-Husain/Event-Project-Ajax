<?php
include('./include/connection.php');
include('./include/header.php');
include('./include/sidebar.php');
?>
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <legent>Volunteer Table</legent>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <!-- yehan ek button ki zarorat hy. id ky sath. -->
                                <button id="btnshow" type="submit" class="btn btn-primary">Show</button>

                                <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Fname</th>
                                            <th>Lname</th>
                                            <th>Email</th>
                                            <th>DOB</th>
                                            <th>Gender</th>
                                            <th>Phone</th>
                                            <th>City</th>
                                            <th>Occasions Type</th>
                                            <th>Experience</th>
                                            <th>Achievments</th>
                                            <th>Skills</th>
                                            <th>Password</th>
                                            <th>Confirm_Password</th>
                                            <th>Address</th>
                                            <th>Image</th>
                                            <th>Update</th>
                                            <th>Delete</th>
                                        </tr>
                                    </thead>
                                    <!-- ab tbody ko id dy ker is k ander wali tr tag ko utha ker ajax waly folder men rkhna hy. -->

                                    <tbody id="volunteer_data">

                                    </tbody>
                                </table>
                            </div>
                        </div>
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
    //code for view
    $(document).ready(function() {
        $("#btnshow").on("click", function(e) {
            $.ajax({
                url: "./ajax-img/vlntr-view.php",
                method: "POST",
                success: function(res) {
                    $("#volunteer_data").html(res);
                    alert(res);

                }
            });
        });
    });

    //Delete
    $(document).on("click", "#btndel", function(e) {
        var del = $(this).data("del");
        // alert(del);
        var del_id = this;

        $.ajax({
            url: "./ajax-img/vlntr-delete.php",
            method: "POST",
            data: {
                delete: del
            },
            // contentType: false,
            // proccessType: false,
            success: function(res) {
                // alert(res);
                if (res == 1) {
                    $(del_id).closest("tr").fadeOut("slow");
                    Swal.fire(
                        'Delete!',
                        'Data has been deleted.',
                        'success'
                    )
                } else if (res == 2) {
                    swal.fire(
                        'Deleted!',
                        'Data has not been deleted.',
                        'error'
                    )
                }
            }
        });
    });
</script>