<?php
include('./include/header.php');
include('./include/sidebar.php');
include('./include/connection.php');
$uid = $_GET['upid'];
$sql = "SELECT * FROM `event` WHERE `event_id`='$uid'";
$run = mysqli_query($conn, $sql);
$efet = mysqli_fetch_assoc($run);
// echo "<pre>";
// print_r($efet);
// echo "</pre>";
// die();
?>
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card">

                        <form id="form1" method="POST" enctype="multipart/form-data">
                            <!-- create an input with type hiddun -->
                            <input type="hidden" name="id" value="<?php echo $efet['event_id'] ?>">

                            <div class="card-header">
                                <legend>Update Event</legend>
                            </div>
                            <div class="card-body">

                                <div class="form-group">
                                    <label>Event Category</label>
                                    <input type="text" class="form-control" name="event_category"
                                        value="<?php echo $efet['event_category'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>Event Title</label>
                                    <input type="text" class="form-control" name="event_title"
                                        value="<?php echo $efet['event_title'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>Start Date</label>
                                    <input type="date" class="form-control" name="start_date"
                                        value="<?php echo $efet['event_start_date'] ?>">
                                </div>

                                <div class="form-group">
                                    <img src="./images/ <?php echo $efet['event_img'] ?>" alt="">
                                </div>

                                <div class="form-group">
                                    <label>Featured Images</label>

                                    <input type="file" class="form-control" name="image[]" multiple>
                                </div>

                                <div class="form-group mb-0">
                                    <label>Description</label>
                                    <textarea class="form-control" required name="description">
                                        <?php echo $efet['event_description'] ?>
                                    </textarea>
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

</div>
<?php
include('./include/footer.php');
?>

<script>
$(document).ready(function() {
    $("#btn1").on("click", function(e) {

        e.preventDefault();
        var formData = new FormData(form1);

        $.ajax({
            url: "./ajax-mlti-img/event-update.php",
            method: "POST",
            contentType: false,
            processData: false,
            data: formData,
            success: function(res) {
                alert(res);

                if (res == 1) {
                    alert("data has update with new pics");
                    window.location.href = "./event_table.php";
                } else if (res == 2) {
                    alert("data has not update with new pics");
                    window.location.href = "./event_table.php";
                } else if (res == 3) {
                    alert("data has updat with old pic");
                    window.location.href = "./event_table.php";
                } else {
                    alert("data has not updat with old pic");
                    window.location.href = "./event_table.php";
                }
            }
        });

    });
});
</script>