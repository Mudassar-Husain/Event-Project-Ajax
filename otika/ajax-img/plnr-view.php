<?php
include('../include/connection.php');
$sql = "SELECT * FROM `planner`";
$run = mysqli_query($conn, $sql);
while ($fet = mysqli_fetch_assoc($run)) {
?>
<tr>
    <td scope="row"><?php echo $fet['planner_id'] ?></td>
    <td><?php echo $fet['planner_fname'] ?></td>
    <td><?php echo $fet['planner_lname'] ?></td>
    <td><?php echo $fet['planner_email'] ?></td>
    <td><?php echo $fet['planner_dob'] ?></td>
    <td><?php echo $fet['planner_gender'] ?></td>
    <td><?php echo $fet['planner_phone'] ?></td>
    <td><?php echo $fet['planner_city'] ?></td>
    <td><?php echo $fet['planner_experience'] ?></td>
    <td><?php echo $fet['planner_achievments'] ?></td>
    <td><?php echo $fet['planner_skills'] ?></td>
    <td><?php echo $fet['planner_partners'] ?></td>
    <td><?php echo $fet['planner_password'] ?></td>
    <td><?php echo $fet['planner_cpassword'] ?></td>
    <td><?php echo $fet['planner_address'] ?></td>
    <td>
        <img src="<?php echo './images/' . $fet['planner_img'] ?>" width="100px" alt="">
    </td>

    <!-- a button for update  -->
    <td><a href="./planner_update.php?upid=<?php echo $fet['planner_id'] ?>"><input type="submit" value="Update"></a>
    </td>

    <!-- a button for delete -->

    <td><a id="btndel" data-del="<?php echo $fet['planner_id'] ?>"><input type="submit" value="Delete"></a>
    </td>
</tr>
<?php
}
?>