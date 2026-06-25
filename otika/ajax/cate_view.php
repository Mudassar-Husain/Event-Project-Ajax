<?php
include('../include/connection.php');
$sql = "SELECT * FROM `category`";
$run = mysqli_query($conn, $sql);
while ($fet = mysqli_fetch_assoc($run)) {
?>
    <tr>
        <td scope="row"><?php echo $fet['category_id'] ?></td>
        <td><?php echo $fet['category_name'] ?></td>
        <td><?php echo $fet['category_description'] ?></td>

        <td><a href="./category_update.php?upid=<?php echo $fet['category_id'] ?>"><input type="submit" value="Update"></a>
        </td>
        <td><a id="btn-del" data-del="<?php echo $fet['category_id'] ?>"><input type="submit" value="Delete"></a>
        </td>
    </tr>
<?php
}


?>