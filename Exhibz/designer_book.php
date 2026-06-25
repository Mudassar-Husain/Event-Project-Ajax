<?php
include('./include/connection.php');
include('./include/header.php');


if(isset($_POST['register'])){
  $event=mysqli_real_escape_string($conn,$_POST['event']);
  $client=mysqli_real_escape_string($conn,$_POST['client']);
  $email=mysqli_real_escape_string($conn,$_POST['email']);
  $contact=mysqli_real_escape_string($conn,$_POST['contact']);
  $title=mysqli_real_escape_string($conn,$_POST['title']);
  $start_date=mysqli_real_escape_string($conn,$_POST['start_date']);
  $start_time=mysqli_real_escape_string($conn,$_POST['start_time']);
  $end_date=mysqli_real_escape_string($conn,$_POST['end_date']);
  $end_time=mysqli_real_escape_string($conn,$_POST['end_time']);
  $seats=mysqli_real_escape_string($conn,$_POST['seats']);
  $venue=mysqli_real_escape_string($conn,$_POST['venue']);
  $city=mysqli_real_escape_string($conn,$_POST['city']);
  $description=mysqli_real_escape_string($conn,$_POST['description']);
  $types=mysqli_real_escape_string($conn,$_POST['types']);
  $p_name=mysqli_real_escape_string($conn,$_POST['p_name']);
  $p_title=mysqli_real_escape_string($conn,$_POST['p_title']);
  $p_email=mysqli_real_escape_string($conn,$_POST['p_email']);
  $p_phone=mysqli_real_escape_string($conn,$_POST['p_phone']);

 $sql=" INSERT INTO `spacific_book`(`booking_event`, `booking_name`, `booking_email`, `booking_contact`, `booking_title`, `booking_start_date`, `booking_start_time`, `booking_end_date`, `booking_end_time`, `booking_seats`, `booking_venue`, `booking_city`, `booking_description`, `booking_type`,`designer_fname`,`designer_title`,`designer_email`,`designer_phone`) VALUES ('$event','$client','$email','$contact','$title','$start_date','$start_time','$end_date','$end_time','$seats','$venue','$city','$description','$types','$p_name','$p_title','$p_email','$p_phone')";

         $run=mysqli_query($conn,$sql);
         if($run){
          $msg="Data Has Inserted";
         }else{
          $msg="Data Not Inserted";
         }
  }
?>

<div class="container-fluid main-content">
    <section class="section">
        <div class="section-body">
            <div class="row mx-auto justify-content-center">
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card">

                        <form method="POST">
                            <?php
                            if(@$msg){
                             echo $msg; 
                            }
            
                            ?>
                            <div class="card-header">
                                <legend>Add Booking</legend>
                            </div>

                            <div class="card-body">
                                <div class="form-group">
                                    <label>Event Category</label>
                                    <select class="form-control" aria-label="Default select example" name="event">
                                        <option selected>Open this select menu</option>
                                        <?php
                                        $sql="SELECT * FROM `category`";
                                        $run=mysqli_query($conn,$sql);
                                        while($fet=mysqli_fetch_assoc($run)){
                                          ?>
                                        <option value="<?php echo $fet['category_id']; ?>">
                                            <?php echo $fet['category_name']?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Client Name</label>
                                    <input type="text" class="form-control" name="client" placeholder="Enter Name"
                                        required>
                                </div>

                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" class="form-control" name="email">
                                </div>

                                <div class="form-group">
                                    <label>Contact No</label>
                                    <input type="text" class="form-control" name="contact">
                                </div>


                                <div class="form-group">
                                    <label>Occasion Title</label>
                                    <input type="text" class="form-control" name="title"
                                        placeholder="Enter Occasion Title">
                                </div>


                                <div class="form-group">
                                    <label>Occasion Start Date</label>
                                    <input type="date" class="form-control" name="start_date">
                                </div>

                                <div class="form-group">
                                    <label>Occasion Start Time</label>
                                    <input type="time" class="form-control" name="start_time">
                                </div>

                                <div class="form-group">
                                    <label>Occasion End Date</label>
                                    <input type="date" class="form-control" name="end_date">
                                </div>

                                <div class="form-group">
                                    <label>Occasion End Time</label>
                                    <input type="time" class="form-control" name="end_time">
                                </div>

                                <div class="form-group">
                                    <label>No Of Seats</label>
                                    <input type="text" class="form-control" name="seats">
                                </div>

                                <div class="form-group">
                                    <label>Select Venue</label>
                                    <select class="form-control" aria-label="Default select example" name="venue">
                                        <option selected>Open this select menu</option>
                                        <?php
                                        $sql="SELECT * FROM `venue`";
                                        $run=mysqli_query($conn,$sql);
                                        while($fet=mysqli_fetch_assoc($run)){
                                            ?>
                                        <option value="<?php echo $fet['venue_id']; ?>"><?php echo $fet['venue_name']?>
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
                                        $sql="SELECT * FROM `city`";
                                        $run=mysqli_query($conn,$sql);
                                        while($fet=mysqli_fetch_assoc($run)){
                                            ?>
                                        <option value="<?php echo $fet['city_id']; ?>"><?php echo $fet['city_name']?>
                                        </option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group mb-0">
                                    <label>Occasion description</label>
                                    <textarea class="form-control" required="" name="description"></textarea>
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
                                <?php
                                $tsql="SELECT * FROM `designer`";
                                $trun=mysqli_query($conn,$tsql);
                                $tfet=mysqli_fetch_assoc($trun);
                                ?>
                                <div class="form-group mb-0">
                                    <label>designer_name</label>
                                    <input type="text" class="form-control" name="p_name"
                                        value="<?php echo $tfet['designer_fname'] ?>" readonly>
                                </div>


                                <div class="form-group mb-0">
                                    <label>designer_title</label>
                                    <input type="text" class="form-control" name="p_title"
                                        value="<?php echo $tfet['designer_title'] ?>" readonly>
                                </div>

                                <div class="form-group mb-0">
                                    <label>designer_email</label>
                                    <input type="text" class="form-control" name="p_email"
                                        value="<?php echo $tfet['designer_email'] ?>" readonly>
                                </div>

                                <div class="form-group mb-0">
                                    <label>designer_phone</label>
                                    <input type="text" class="form-control" name="p_phone"
                                        value="<?php echo $tfet['designer_phone'] ?>" readonly>
                                </div>

                                <div class="card-footer text-right">
                                    <button class="btn btn-primary" name="register">Submit</button>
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