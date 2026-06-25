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
                            <legend>Booking Table</legend>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <!-- yehan ek button ki zarorat hy. id ky sath. -->
                                <button id="btnshow" type="submit" class="btn btn-primary">Show</button>
                                <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Event Category</th>
                                            <th>Client Name</th>
                                            <th>Email</th>
                                            <th>Contact No</th>
                                            <th>Occasion Title</th>
                                            <th>Start Date</th>
                                            <th>Start Time</th>
                                            <th>End Date</th>
                                            <th>End Time</th>
                                            <th>No Of Seats</th>
                                            <th>Select Venue</th>
                                            <th>Venue City</th>
                                            <th>Occasion Description</th>
                                            <th>Occasion Type</th>
                                            <th>Update</th>
                                            <th>Delete</th>
                                        </tr>
                                    </thead>

                                    <!-- ab tbody ko id dy ker is k ander wali tr tag ko utha ker ajax waly folder men rkhna hy. -->
                                    <tbody id="booking_data">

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
    //  show data in table button 
    $(document).ready(function() {
        $("#btnshow").on("click", function(e) {

            e.preventDefault();
            $.ajax({
                url: "./ajax/booking_view.php",
                method: "GET",
                success: function(res) {
                    $("#booking_data").html(res);
                }
            });
        });
    });

    //Delete code
    $(document).on("click", "#btn-del", function(e) {
        var del = $(this).data("del");
        var del_id = this;
        $.ajax({
            url: "./ajax/booking_delete.php",
            method: "POST",
            data: {
                delete: del
            },
            success: function(res) {
                alert(res);
                if (res == 1) {
                    $(del_id).closest("tr").
                    fadeOut("slow");
                    Swal.fire(
                        'Deleted!',
                        'Data has been deleted.',
                        'success'
                    )
                }
            }
        })
    })
</script>