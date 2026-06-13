<?php
session_start();

if(!isset($_SESSION['student_id']))
{
    header("Location: login.php");
    exit();
}

include("../includes/db.php");
include("../includes/header.php");

$student_id = $_SESSION['student_id'];

mysqli_query(
    $conn,
    "UPDATE notifications
     SET is_read=1
     WHERE student_id='$student_id'"
);

$notifications = mysqli_query(
    $conn,
    "SELECT * FROM notifications
     WHERE student_id='$student_id'
     ORDER BY created_at DESC"
);
?>

<div class="dashboard-wrapper">

    <?php include("../includes/sidebar.php"); ?>

    <div class="dashboard-content">

        <div class="welcome-card mb-4">

            <h2>
                Notifications 🔔
            </h2>

            <p class="mb-0">
                View faculty approval and rejection updates.
            </p>

        </div>

        <div class="info-card">

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                <h4 class="mb-0">
                    Recent Notifications
                </h4>

                <a href="dashboard.php" class="btn btn-soft">
                    Back to Dashboard
                </a>

            </div>

            <?php
            if(mysqli_num_rows($notifications) > 0)
            {
                while($note = mysqli_fetch_assoc($notifications))
                {
                    ?>

                    <div class="subject-box mb-3">

                        <p class="mb-1">
                            <?php echo $note['message']; ?>
                        </p>

                        <small class="text-muted">
                            <?php echo $note['created_at']; ?>
                        </small>

                    </div>

                    <?php
                }
            }
            else
            {
                ?>

                <p class="text-muted">
                    No notifications yet.
                </p>

                <?php
            }
            ?>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>