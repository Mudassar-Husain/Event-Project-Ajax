  <?php

    $sql = "SELECT * FROM `booking` INNER JOIN `category` ON booking.booking_event= category.category_id INNER JOIN `venue` ON booking.booking_venue=venue.venue_id INNER JOIN `city` ON booking.booking_city=city.city_id";
    $run = mysqli_query($conn, $sql);
    while ($fet = mysqli_fetch_assoc($run)) {
    ?>
      <tr>
          <td scope="row"><?php echo $fet['booking_id'] ?></td>
          <td><?php echo $fet['category_name'] ?></td>
          <td><?php echo $fet['booking_name'] ?></td>
          <td><?php echo $fet['booking_email'] ?></td>
          <td><?php echo $fet['booking_contact'] ?></td>
          <td><?php echo $fet['booking_title'] ?></td>
          <td><?php echo $fet['booking_start_date'] ?></td>
          <td><?php echo $fet['booking_start_time'] ?></td>
          <td><?php echo $fet['booking_end_date'] ?></td>
          <td><?php echo $fet['booking_end_time'] ?></td>
          <td><?php echo $fet['booking_seats'] ?></td>
          <td><?php echo $fet['venue_name'] ?></td>
          <td><?php echo $fet['city_name'] ?></td>
          <td><?php echo $fet['booking_description'] ?></td>
          <td><?php echo $fet['booking_type'] ?></td>
          <td><a href="./booking_update.php?upid=<?php echo $fet['booking_id'] ?>"><input
                      type="submit" value="Update"></a></td>
          <td><a href="./booking_delete.php?delid=<?php echo $fet['booking_id'] ?>"><input
                      type="submit" value="Delete"></a></td>
      </tr>
  <?php
    }

    ?>