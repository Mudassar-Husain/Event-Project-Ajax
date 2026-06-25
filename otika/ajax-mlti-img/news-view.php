<?php
include('../include/connection.php');
$sql = "SELECT * FROM `news`";
$run = mysqli_query($conn, $sql);
while ($fet = mysqli_fetch_assoc($run)) {
?>
    <tr>
        <td scope="row"><?php echo $fet['news_id'] ?></td>
        <td><?php echo $fet['news_category'] ?></td>
        <td><?php echo $fet['news_title'] ?></td>

        <td>
            <?php
            $photo = unserialize($fet['news_img']);
            foreach ($photo as $img) {
            ?>
                <img src="<?php echo './images/' . $img ?>" width="100px">
            <?php } ?>
        </td>
        <td><?php echo $fet['news_description'] ?></td>
        <td><?php echo $fet['news_status'] ?></td>
        <!-- a button for update  -->
        <td><a href="./news_update.php?upid=<?php echo $fet['news_id'] ?>"><input type="submit" value="Update"></a></td>
        <!-- a button for delete -->
        <td><a id="btn_del" data-del="<?php echo $fet['news_id'] ?>"><input type="submit" value="Delete"></a></td>
    </tr>
<?php
}
?>