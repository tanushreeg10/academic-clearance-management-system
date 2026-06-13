<div class="student-sidebar">
<?php

$notification_count = 0;

if(isset($_SESSION['student_id']))
{
    include("../includes/db.php");

    $student_id = $_SESSION['student_id'];

    $count_query = mysqli_query(
        $conn,
        "SELECT id FROM notifications
         WHERE student_id='$student_id'
         AND is_read=0"
    );

    $notification_count = mysqli_num_rows($count_query);
}

?>
    <div class="sidebar-brand">

        <h4>ACMS</h4>

        <p>Student Panel</p>

    </div>

    <a href="../student/dashboard.php"
       class="sidebar-link">

        <i class="fas fa-home"></i>
        Dashboard

    </a>

    <a href="../student/profile.php"
       class="sidebar-link">

        <i class="fas fa-user"></i>
        My Profile

    </a>

    <a href="../student/report.php"
       class="sidebar-link">

        <i class="fas fa-file-alt"></i>
        Clearance Report

    </a>
    <a href="../student/notifications.php"
   class="sidebar-link d-flex justify-content-between align-items-center">

    <span>
        <i class="fas fa-bell"></i>
        Notifications
    </span>

    <?php
    if($notification_count > 0)
    {
        ?>

        <span class="badge rounded-pill bg-danger">
            <?php echo $notification_count; ?>
        </span>

        <?php
    }
    ?>

</a>

    <a href="../student/logout.php"
       class="sidebar-link logout-link">

        <i class="fas fa-sign-out-alt"></i>
        Logout

    </a>

</div>