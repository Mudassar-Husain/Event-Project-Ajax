 <?php
    include('../include/connection.php');
    $sql = "SELECT * FROM `role`";
    $run = mysqli_query($conn, $sql);
    while ($fet = mysqli_fetch_assoc($run)) {
    ?>
 <tr>

     <td><?php echo $fet['id'] ?></td>
     <td><?php echo $fet['name'] ?></td>
     <td><?php echo $fet['access'] ?></td>
     <?php
            $role = unserialize($fet['role']);
            ?>
     <td>
         <?php echo implode(",", $role) ?>
     </td>

     <!-- update button  -->
     <td><a href="./role_update.php?upid=<?php echo $fet['id'] ?>"><input type="submit" value="Update"
                 class="btn btn-success"></a></td>

     <!-- delete button  -->
     <td><a id="btn-del" data-del="<?php echo $fet['id'] ?>"><input type="submit" value="Delete"
                 class="btn btn-danger"></a>
     </td>

 </tr>
 <?php } ?>