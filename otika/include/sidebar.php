<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="index.html"> <img alt="image" src="<?php echo './images/'.$img_fet['profile_logo']?>"
                    class="header-logo" /> <span class="logo-name">EVENT PLANNER</span>
            </a>
        </div>
        <?php
        $role = $_SESSION['role'];
        $sql = "SELECT * FROM `role` WHERE `name`='$role'";
        $run = mysqli_query($conn,$sql);
        $fet = mysqli_fetch_assoc($run);
        $rol =unserialize($fet['role']);
        $ass =$fet['access'];
        $iaccess = $fet['name'];
        ?>

        <ul class="sidebar-menu">
            <li class="menu-header">Main</li>
            <li class="dropdown active">
                <a href="index.html" class="nav-link"><i data-feather="monitor"></i><span>Dashboard</span></a>
            </li>
            <?php
            if($ass=="all" || in_array('category',$rol)){
            ?>
            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i
                        data-feather="briefcase"></i><span>Category</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="./add_category_form.php">Add Category</a></li>
                    <li><a class="nav-link" href="./view_category.php">View Category</a></li>
                </ul>
            </li>
            <?php
            }
            if($ass=="all" || in_array('planner',$rol)){
            ?>
            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i
                        data-feather="briefcase"></i><span>Planner</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="./planner_form.php">Add Planner</a></li>
                    <li><a class="nav-link" href="./planner_table.php">View Planner</a></li>
                </ul>
            </li>
            <?php
            }
            if($ass=="all" || in_array('designer',$rol)){
            ?>
            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i
                        data-feather="briefcase"></i><span>Designer</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="./designer_form.php">Add designer</a></li>
                    <li><a class="nav-link" href="./designer_table.php">View designer</a></li>
                </ul>
            </li>
            <?php
            }
            if($ass=="all" || in_array('volunteer',$rol)){
            ?>
            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i
                        data-feather="briefcase"></i><span>Volunteer</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="./volunteer_form.php">Add volunteer</a></li>
                    <li><a class="nav-link" href="./volunteer_table.php">View volunteer</a></li>
                </ul>
            </li>
            <?php
            }
            if($ass=="all" || in_array('venue',$rol)){
            ?>

            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="briefcase"></i><span>Venue
                    </span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="./venue_form.php">Add Venue</a></li>
                    <li><a class="nav-link" href="./venue_table.php">View Venue</a></li>
                </ul>
            </li>
            <?php
            }
            if($ass=="all" || in_array('city',$rol)){
            ?>
            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i
                        data-feather="briefcase"></i><span>City</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="./city_form.php">Add City</a></li>
                    <li><a class="nav-link" href="./city_table.php">View City</a></li>
                </ul>
            </li>
            <?php
            }
            if($ass=="all" || in_array('booking',$rol)){
            ?>
            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i
                        data-feather="briefcase"></i><span>Booking</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="./booking_form.php">Add Booking</a></li>
                    <li><a class="nav-link" href="./booking_table.php">View Booking</a></li>
                </ul>
            </li>
            <?php
            }
            if($ass=="all" || in_array('event',$rol)){
            ?>
            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i
                        data-feather="briefcase"></i><span>Event</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="./event_form.php">Add Event</a></li>
                    <li><a class="nav-link" href="./event_table.php">View Event</a></li>
                </ul>
            </li>
            <?php
            }
            if($ass=="all" || in_array('news',$rol)){
            ?>
            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i
                        data-feather="briefcase"></i><span>News</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="./news_form.php">Add News</a></li>
                    <li><a class="nav-link" href="./news_table.php">View News</a></li>
                </ul>
            </li>
            <?php
            }
            if($ass=="all" || in_array('role',$rol)){
            ?>
            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i
                        data-feather="briefcase"></i><span>Role</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="./role_form.php">Add Role</a></li>
                    <li><a class="nav-link" href="./role_table.php">View Role</a></li>
                </ul>
            </li>
            <?php
            }
            if($ass=="all" || in_array('profile',$rol)){
            ?>
            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i
                        data-feather="briefcase"></i><span>profile</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="./profile.php">Add profile</a></li>
                    <li><a class="nav-link" href="./profile.php">View profile</a></li>
                </ul>
            </li>
            <?php
            }
            ?>
        </ul>
    </aside>
</div>