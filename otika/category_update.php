<?php
include('./include/connection.php');
include('./include/header.php');
include('./include/sidebar.php');
$id = $_GET['upid'];
$sql = "SELECT * FROM `category` WHERE `category_id`='$id'";
$run = mysqli_query($conn, $sql);
$fet = mysqli_fetch_assoc($run);
?>
<div class="main-content">
  <section class="section">
    <div class="section-body">
      <div class="row">
        <div class="col-12 col-md-6 col-lg-6">
          <div class="card">
            <a href="./view_category.php" class="btn btn-primary"> View Category</a>
            <form method="POST" id="form1">
              <div class="card-header">
                <legend>Update Category</legend>
              </div>
              <div class="card-body">

                <div class="form-group">
                  <!-- input with type hidden -->
                  <input type="hidden" class="form-control" name="cate_id"
                    value="<?php echo $fet['category_id'] ?>">
                  <label>Category Name</label>
                  <input type=" text" class="form-control" name="category_name"
                    value="<?php echo $fet['category_name'] ?>">
                </div>
                <div class="form-group mb-0">
                  <label>Description</label>
                  <textarea class="form-control" required="" name="description"
                    value="<?php echo $fet['category_description'] ?>"><?php echo $fet['category_description'] ?></textarea>
                </div>
              </div>
              <div class="card-footer text-right">
                <button id="btn-update" type="submit" class="btn btn-primary"
                  name="register">Update</button>
              </div>
            </form>
          </div>

        </div>

      </div>
    </div>
  </section>
  <!-- [javascript code] -->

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
        url: "./ajax/cat_update.php",
        method: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(res) {
          // alert(res);
          if (res == 1) {
            alert("Category Insert");

            window.location.href = "./view_category.php";
          } else {
            alert("Category Not Insert");

            window.location.href = "./view_category.php";
          }
        },
        error: function() {
          Swal.fire("Oops!", "Something went wrong with the request.", "error");
        }
      });
    });
  });
</script>