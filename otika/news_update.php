<?php
include('./include/connection.php');
include('./include/header.php');
include('./include/sidebar.php');
$uid = $_GET['upid'];
$sql = "SELECT * FROM `news` WHERE `news_id`='$uid'";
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
                            <!-- create an input with type hidden -->
                            <input type="hidden" name="id-number" value="<?php echo $fet['news_id'] ?>">


                            <div class="card-header">
                                <legend>Update News</legend>
                            </div>
                            <div class="card-body">

                                <div class="form-group">
                                    <label>News Category</label>
                                    <input type="text" class="form-control" name="news_category"
                                        placeholder="Select Category" value="<?php echo $fet['news_category'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>News Title</label>
                                    <input type="text" class="form-control" name="news_title"
                                        value="<?php echo $fet['news_title'] ?>">
                                </div>


                                <div class="form-group">
                                    <label>Featured Images</label>
                                    <input type="file" class="form-control" name="image[]" multiple>
                                </div>

                                <div class="form-group mb-0">
                                    <label>Description</label>
                                    <textarea class="form-control" required="" name="description"
                                        value="<?php echo $fet['news_description'] ?>"><?php echo $fet['news_description'] ?></textarea>
                                </div>

                                <div>
                                    <label for="">Status</label>
                                </div>
                                <?php
                $status = $fet['news_status'];
                if ($status == "on") {
                  $on = "checked";
                }
                if ($status == "off") {
                  $off = "checked";
                }
                ?>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" <?php echo @$on ?> type="radio" name="status"
                                        id="inlineRadio1" value="on">
                                    <label class="form-check-label" for="inlineRadio1">ON</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" <?php echo @$off ?> type="radio" name="status"
                                        id="inlineRadio2" value="off">
                                    <label class="form-check-label" for="inlineRadio2">OFF</label>
                                </div>

                            </div>

                            <div class="card-footer text-right">
                                <button id="update-multi" class="btn btn-primary" name="register">Submit</button>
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
// code for update 
$(document).ready(function() {
    $("#update-multi").on("click", function(e) {
        // alert(e);
        e.preventDefault();
        var formData = new FormData(form1);
        // alert(formData);
        // die();
        $.ajax({
            url: "./ajax-mlti-img/newsupdate.php",
            method: "POST",
            contentType: false,
            processData: false,
            data: formData,
            success: function(res) {
                // alert(res)

                if (res == 1) {
                    alert("data has update with new pics");
                    window.location.href = "./news_table.php";
                } else if (res == 2) {
                    alert("data has not update with new pics");
                    window.location.href = "./news_table.php";
                } else if (res == 3) {
                    alert("data has updat with old pic");
                    window.location.href = "./news_table.php";
                } else if (res == 4) {
                    alert("data has not updat with old pic");
                    window.location.href = "./news_table.php";
                }
            }
        });
    });
});
</script>