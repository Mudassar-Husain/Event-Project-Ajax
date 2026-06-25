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
                <legend>Add News</legend>
              </div>
              <div class="card-body">

                <div class="form-group">
                  <label>News Category</label>
                  <input type="text" class="form-control" name="news_category"
                    placeholder="Select Category">
                </div>

                <div class="form-group">
                  <label>News Title</label>
                  <input type="text" class="form-control" name="news_title">
                </div>

                <!-- <div class="form-group">
                        <label>Start Date</label>
                        <input type="date" class="form-control" name="start_date">
                      </div> -->

                <div class="form-group">
                  <label>Featured Images</label>
                  <input type="file" class="form-control" name="image[]" multiple>
                </div>

                <div class="form-group mb-0">
                  <label>Description</label>
                  <textarea class="form-control" required="" name="description"></textarea>
                </div>

                <div>
                  <label for="">Status</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio1"
                    value="on">
                  <label class="form-check-label" for="inlineRadio1">ON</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="status" id="inlineRadio2"
                    value="off">
                  <label class="form-check-label" for="inlineRadio2">OFF</label>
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
<!-- code for insert data -->
<script>
  $(document).ready(function() {
    $('#submit').on("click", function(e) {
      e.preventDefault();
      var formData = new FormData(form1);
      $.ajax({
        url: "./ajax-mlti-img/news-ajax.php",
        method: "POST",
        contentType: false,
        processData: false,
        data: formData,
        success: function(res) {
          if (res == 1) {
            alert("Data Has Insert");
            $("#form1").trigger("reset");
          } else {
            alert("Not Inserted");
          }
        }
      })
    })
  })
</script>