<?php
include('./include/connection.php');
include('./include/header.php');
include('./include/sidebar.php');
$uid = $_GET['upid'];
$sql = "SELECT * FROM `booking` WHERE `booking_id`='$uid'";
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
                                <legend>Update Booking</legend>
                            </div>

                            <div class="card-body">
                                <div class="form-group">

                                    <!-- input with type hidden -->
                                    <input type="hidden" class="form-control" name="city_id"
                                        value="<?php echo $fet['booking_id'] ?>">
                                    <label>Event Category</label>
                                    <select class="form-control" aria-label="Default select example" name="event">
                                        <option selected>Open this select menu</option>
                                        <?php
                                        $sql = "SELECT * FROM `category`";
                                        $run = mysqli_query($conn, $sql);
                                        while ($fet = mysqli_fetch_assoc($run)) {
                                        ?>
                                            <option value="<?php echo $fet['category_id']; ?>">
                                                <?php echo $fet['category_name'] ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Client Name</label>
                                    <input type="text" class="form-control" name="client" placeholder="Enter Name"
                                        required value="<?php echo $fet['booking_name'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" class="form-control" name="email"
                                        value="<?php echo $fet['booking_email'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>Contact No</label>
                                    <input type="text" class="form-control" name="contact"
                                        value="<?php echo $fet['booking_contact'] ?>">
                                </div>


                                <div class="form-group">
                                    <label>Occasion Title</label>
                                    <input type="text" class="form-control" name="title"
                                        placeholder="Enter Occasion Title" value="<?php echo $fet['booking_title'] ?>">
                                </div>


                                <div class="form-group">
                                    <label>Occasion Start Date</label>
                                    <input type="date" class="form-control" name="start_date"
                                        value="<?php echo $fet['booking_start_date'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>Occasion Start Time</label>
                                    <input type="time" class="form-control" name="start_time"
                                        value="<?php echo $fet['booking_start_time'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>Occasion End Date</label>
                                    <input type="date" class="form-control" name="end_date"
                                        value="<?php echo $fet['booking_end_date'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>Occasion End Time</label>
                                    <input type="time" class="form-control" name="end_time"
                                        value="<?php echo $fet['booking_end_time'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>No Of Seats</label>
                                    <input type="text" class="form-control" name="seats"
                                        value="<?php echo $fet['booking_seats'] ?>">
                                </div>

                                <div class="form-group">
                                    <label>Select Venue</label>
                                    <select class="form-control" aria-label="Default select example" name="venue">
                                        <option selected>Open this select menu</option>
                                        <?php
                                        $sql = "SELECT * FROM `venue`";
                                        $run = mysqli_query($conn, $sql);
                                        while ($fet = mysqli_fetch_assoc($run)) {
                                        ?>
                                            <option value="<?php echo $fet['venue_id']; ?>"><?php echo $fet['venue_name'] ?>
                                            </option>
                                        <?php
                                        }
                                        ?>
                                    </select>

                                </div>

                                <div class="form-group">
                                    <label>Select City</label>
                                    <select class="form-control" aria-label="Default select example" name="city">
                                        <option selected>Open this select menu</option>
                                        <?php
                                        $sql = "SELECT * FROM `city`";
                                        $run = mysqli_query($conn, $sql);
                                        while ($fet = mysqli_fetch_assoc($run)) {
                                        ?>
                                            <option value="<?php echo $fet['city_id']; ?>"><?php echo $fet['city_name'] ?>
                                            </option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group mb-0">
                                    <label>Occasion description</label>
                                    <textarea class="form-control" required="" name="description"
                                        value="<?php echo $fet['booking_description'] ?>"></textarea>
                                </div>

                                <div>
                                    <label for="">Occasion Type</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="types" id="inlineRadio1"
                                        value="conform">
                                    <label class="form-check-label" for="inlineRadio1">Conform</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="types" id="inlineRadio2"
                                        value="Pending">
                                    <label class="form-check-label" for="inlineRadio2">Pending</label>
                                </div>


                                <div class="card-footer text-right">
                                    <button id="btn-update" class="btn btn-primary" name="register">Submit</button>
                                </div>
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
                url: "./ajax/booking_update.php",
                method: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(res) {
                    // alert(res);
                    if (res == 1) {
                        alert("Booking Updated");
                        window.location.href = "./booking_table.php";
                    } else {
                        alert("Booking not Update");
                        window.location.href = "./booking_table.php";
                    }
                },
                error: function() {
                    Swal.fire("Oops!", "Something went wrong with the request.", "error");
                }
            });
        });
    });
</script>