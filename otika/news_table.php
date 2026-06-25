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
              <legend>News Table</legend>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <!-- create a button here. -->
                <button type="button" id="btn1" class="btn btn-outline-primary my-2 ">Show Data</button>
                <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                  <thead>
                    <tr>
                      <th>News ID</th>
                      <th>News Category</th>
                      <th>News Title</th>
                      <th>News Image</th>
                      <th>News Description</th>
                      <th>News Status</th>
                      <th>Update</th>
                      <th>Delete</th>
                    </tr>
                  </thead>
                  <tbody id="news_data">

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
  // show data in table
  $(document).ready(function() {
    $("#btn1").on("click", function(e) {
      e.preventDefault(); // prevent form submit if inside a form
      $.ajax({
        url: "./ajax-mlti-img/news-view.php",
        method: "POST",
        success: function(res) {
          $("#news_data").html(res);
        }
      });
    });
  });

  // Delete code
  $(document).on("click", "#btn_del", function() {
    alert();
    var del = $(this).data("del");
    var del_id = this;
    $.ajax({
      url: "./ajax-mlti-img/news-delete.php",
      method: "POST",
      data: {
        delete: del
      },
      success: function(res) {
        if (res == 1) {
          alert("Data Delete");
          $(del_id).closest("tr").fadeOut("slow");
        } else if (res == 2) {
          Swal.fire(
            'Deleted!',
            'Data has not been deleted.',
            'error'
          )
        }
      }
    });
  });
</script>