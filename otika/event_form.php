<?php
include('./include/connection.php');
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
                                <legend>Add Event</legend>
                            </div>
                            <div class="card-body">

                                <div class="form-group">
                                    <label>Event Category</label>
                                    <input type="text" class="form-control" name="event_category">
                                </div>

                                <div class="form-group">
                                    <label>Event Title</label>
                                    <input type="text" class="form-control" name="event_title">
                                </div>

                                <div class="form-group">
                                    <label>Start Date</label>
                                    <input type="date" class="form-control" name="start_date">
                                </div>

                                <div class="form-group">
                                    <label>Choose Image</label>
                                    <input type="file" class="form-control" name="image[]" multiple>
                                </div>

                                <div class="form-group mb-0">
                                    <label>Description</label>
                                    <textarea class="form-control" required="" name="description"></textarea>
                                </div>

                            </div>

                            <div class="card-footer text-right">
                                <button id="submit" class="btn btn-primary" name="register">Submit</button>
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
    // alert();
    $('#submit').on("click", function(e) {

        e.preventDefault();
        var formData = new FormData(form1);
        // alert(form1);

        $.ajax({
            url: "./ajax-mlti-img/event-ajax.php",
            method: "POST",
            contentType: false,
            processData: false,
            data: formData,
            success: function(res) {
                // alert(res);
                // die();
                if (res == 1) {
                    alert("Data Has Insert");
                    $("#form1").trigger("reset");
                } else {
                    alert("Not inserted");
                }
            }
        })
    })
})
</script>