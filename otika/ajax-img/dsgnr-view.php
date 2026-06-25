<?php
include('../include/connection.php');
$sql = "SELECT * FROM `designer`";
$run = mysqli_query($conn, $sql);
while ($fet = mysqli_fetch_assoc($run)) {
?>
    <tr>
        <td scope="row"><?php echo $fet['designer_id'] ?></td>
        <td><?php echo $fet['designer_fname'] ?></td>
        <td><?php echo $fet['designer_lname'] ?></td>
        <td><?php echo $fet['designer_email'] ?></td>
        <td><?php echo $fet['designer_dob'] ?></td>
        <td><?php echo $fet['designer_gender'] ?></td>
        <td><?php echo $fet['designer_phone'] ?></td>
        <td><?php echo $fet['designer_city'] ?></td>
        <td><?php echo $fet['designer_exp'] ?></td>
        <td><?php echo $fet['designer_ordered'] ?></td>
        <td><?php echo $fet['designer_descrip'] ?></td>
        <td><?php echo $fet['designer_company'] ?></td>
        <td><?php echo $fet['designer_color'] ?></td>
        <td><?php echo $fet['designer_tools'] ?></td>
        <td><?php echo $fet['designer_written'] ?></td>
        <td><?php echo $fet['designer_number'] ?></td>
        <td><?php echo $fet['designer_pass'] ?></td>
        <td><?php echo $fet['designer_cpass'] ?></td>
        <td><?php echo $fet['designer_address'] ?></td>
        <td>
            <img src="<?php echo './images/' . $fet['designer_img'] ?>" width="100px" alt="">
        </td>
        <!-- a button for update  -->
        <td><a href="./designer_update.php?upid=<?php echo $fet['designer_id'] ?>"><input type="submit" value="Update"></a>
        </td>
        <!-- a button for delete -->
        <td><a id="btndel" data-del="<?php echo $fet['designer_id'] ?>"><input type="submit" value="Delete"></a>
        </td>
    </tr>
<?php
}
?>