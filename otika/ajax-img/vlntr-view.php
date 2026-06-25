  <?php
  include('../include/connection.php');
  $sql = "SELECT * FROM `volunteer`";
  $run = mysqli_query($conn, $sql);
  while ($fet = mysqli_fetch_assoc($run)) {
  ?>
    <tr>
      <td scope="row"><?php echo $fet['volunteer_id'] ?></td>
      <td><?php echo $fet['volunteer_fname'] ?></td>
      <td><?php echo $fet['volunteer_lname'] ?></td>
      <td><?php echo $fet['volunteer_email'] ?></td>
      <td><?php echo $fet['volunteer_dob'] ?></td>
      <td><?php echo $fet['volunteer_gender'] ?></td>
      <td><?php echo $fet['volunteer_phone'] ?></td>
      <td><?php echo $fet['volunteer_city'] ?></td>
      <td><?php echo $fet['volunteer_occasions'] ?></td>
      <td><?php echo $fet['volunteer_exp'] ?></td>
      <td><?php echo $fet['volunteer_achiv'] ?></td>
      <td><?php echo $fet['volunteer_skills'] ?></td>
      <td><?php echo $fet['volunteer_pass'] ?></td>
      <td><?php echo $fet['volunteer_cpass'] ?></td>
      <td><?php echo $fet['volunteer_address'] ?></td>

      <td>
        <img src="<?php echo './images/' . $fet['volunteer_img'] ?>" width="100px" alt="">
      </td>
      <!-- a button for update  -->
      <td><a href="./volunteer_update.php?upid=<?php echo $fet['volunteer_id'] ?>"><input type="submit"
            value="Update"></a></td>

      <!-- a button for delete -->
      <td><a id="btndel" data-del="<?php echo $fet['volunteer_id'] ?>"><input type="submit" value="Delete"></a></td>
    </tr>
  <?php
  }
  ?>