<?php
include('./include/connection.php');
include('./include/header.php');
include('./include/sidebar.php');
$uid = $_GET['upid'];
$sql = "SELECT * FROM `city` WHERE `city_id`='$uid'";
$run = mysqli_query($conn, $sql);
$fet = mysqli_fetch_assoc($run);
?>
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card">
                        <form method="POST" id="form1">
                            <div class="card-header">
                                <legend>Update City</legend>
                            </div>

                            <div class="card-body">
                                <div class="form-group">
                                    <!-- input with type hidden -->
                                    <input type="hidden" class="form-control" name="city_id"
                                        value="<?php echo $fet['city_id'] ?>">
                                    <label>City Name</label>
                                    <input type="text" class="form-control" name="city_name"
                                        value="<?php echo $fet['city_name'] ?>">
                                </div>
                                <div class="form-group mb-0">
                                    <label>Description</label>
                                    <textarea class="form-control" required="" name="description"
                                        value="<?php echo $fet['city_description'] ?>"><?php echo $fet['city_description'] ?></textarea>
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <button id="btn-update" class="btn btn-primary" name="register">Update</button>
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
            e.preventDefault();
            var formData = new FormData(form1);

            $.ajax({
                url: "./ajax/city_update.php",
                method: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(res) {
                    // alert(res);
                    if (res == 1) {
                        alert("City Updated");
                        window.location.href = "./city_table.php";
                    } else {
                        alert("City not Update");
                        window.location.href = "./city_table.php";
                    }
                },
                error: function() {
                    Swal.fire("Oops!", "Something went wrong with the request.", "error");
                }
            });
        });
    });
</script>