<?php
include('../include/connection.php');
$sql = "SELECT * FROM `venue`";
$run = mysqli_query($conn, $sql);
while ($fet = mysqli_fetch_assoc($run)) {
?>
    <tr>
        <td scope="row"><?php echo $fet['venue_id'] ?></td>
        <td><?php echo $fet['venue_name'] ?></td>
        <td><?php echo $fet['venue_description'] ?></td>
        <!-- update button  -->
        <td><a href="./venue_update_ajax.php?upid=<?php echo $fet['venue_id'] ?>"><input type="submit" value="Update"></a>
        </td>
        <!-- delete button  -->
        <td><a id="btn-del" data-del="<?php echo $fet['venue_id'] ?>"><input type="submit" value="Delete"></a></td>
    </tr>
<?php
}

?>