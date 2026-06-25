 <?php
   include('../include/connection.php');
   $sql = "SELECT * FROM `city`";
   $run = mysqli_query($conn, $sql);
   while ($fet = mysqli_fetch_assoc($run)) {
   ?>
    <tr>
       <td scope="row"><?php echo $fet['city_id'] ?></td>
       <td><?php echo $fet['city_name'] ?></td>
       <td><?php echo $fet['city_description'] ?></td>
       <!-- update button  -->
       <td><a href="./city_update.php?upid=<?php echo $fet['city_id'] ?>"><input type="submit" value="Update"></a></td>
       <!-- delete button  -->
       <td><a id="btn-del" data-del="<?php echo $fet['city_id'] ?>"><input type="submit" value="Delete"></a></td>
    </tr>
 <?php
   }
   ?>