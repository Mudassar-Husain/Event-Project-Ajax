 <?php
    include('../include/connection.php');

    $sql = "SELECT * FROM `event`";
    $run = mysqli_query($conn, $sql);
    while ($fet = mysqli_fetch_assoc($run)) {
    ?>
     <tr>
         <td scope="row"><?php echo $fet['event_id'] ?></td>
         <td><?php echo $fet['event_category'] ?></td>
         <td><?php echo $fet['event_title'] ?></td>
         <td><?php echo $fet['event_start_date'] ?></td>
         <td>
             <?php
                $photo = unserialize($fet['event_img']);
                foreach ($photo as $img) {
                ?>
                 <img src="<?php echo './images/' . $img ?>" width="100px">
             <?php } ?>
         </td>
         <td><?php echo $fet['event_description'] ?></td>

         <!-- a button for update  -->
         <td><a href="./event_update.php?upid=<?php echo $fet['event_id'] ?>"><input type="submit" value="Update"></a></td>
         <!-- a button for delete -->
         <td><a id="btn_del" data-del="<?php echo $fet['event_id'] ?>"><input type="submit" value="Delete"></a></td>

     </tr>
 <?php
    }
    ?>