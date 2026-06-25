<?php
include('./include/header.php');
include('./include/sidebar.php');
include('./include/connection.php');
?>

<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Role Table</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <!-- yehan ek button ki zarorat hy. id ky sath. -->
                                <button id="btnshow" type="submit" class="btn btn-primary">Show</button>

                                <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th>ID#</th>
                                            <th>Role Name</th>
                                            <th>Access</th>
                                            <th>Roles</th>
                                            <th>Update</th>
                                            <th>Delete</th>
                                        </tr>
                                    </thead>
                                    <tbody id="role_data">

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
            url: "./ajax-role/role-view.php",
            method: "GET",
            success: function(res) {
                $("#role_data").html(res);
            }
        });
    });
});

//Delete code
$(document).on("click", "#btn-del", function(e) {
    // alert(e);
    var del = $(this).data("del");
    // alert(del);
    var del_id = this;
    $.ajax({
        url: "./ajax-role/role-delete.php",
        method: "POST",
        data: {
            delete: del
        },

        success: function(res) {

            // alert(res);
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