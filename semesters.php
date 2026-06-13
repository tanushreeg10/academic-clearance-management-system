<?php
session_start();

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
    exit();
}

include("../includes/db.php");
include("../includes/header.php");

if(!isset($_GET['department_id']))
{
    header("Location: dashboard.php");
    exit();
}

$department_id = intval($_GET['department_id']);

$dept_query = mysqli_query(
    $conn,
    "SELECT * FROM departments
     WHERE id='$department_id'"
);

if(mysqli_num_rows($dept_query) == 0)
{
    header("Location: dashboard.php");
    exit();
}

$department = mysqli_fetch_assoc($dept_query);
?>

<div class="dashboard-wrapper">

    <?php include("sidebar.php"); ?>

    <div class="dashboard-content">

        <div class="welcome-card mb-4">
            <h2>
                <?php echo $department['department_name']; ?> Department
            </h2>

            <p class="mb-0">
                Select semester to view student clearance status.
            </p>
        </div>

        <div class="info-card">

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <h4 class="mb-0">
                    Semester-wise Monitoring
                </h4>

                <a href="dashboard.php" class="btn btn-soft">
                    Back to Dashboard
                </a>
            </div>

            <div class="row g-4">

                <?php
                for($i=1; $i<=8; $i++)
                {
                    $student_count_query = mysqli_query(
                        $conn,
                        "SELECT id FROM students
                         WHERE department_id='$department_id'
                         AND semester='$i'"
                    );

                    $student_count = mysqli_num_rows($student_count_query);
                    ?>

                    <div class="col-xl-3 col-lg-4 col-md-6">

                        <div class="info-card">

                            <h5>
                                Semester <?php echo $i; ?>
                            </h5>

                            <p class="text-muted">
                                <?php echo $student_count; ?> Students
                            </p>

                            <a
                            href="matrix.php?department_id=<?php echo $department_id; ?>&semester=<?php echo $i; ?>"
                            class="btn btn-primary-custom">

                                View Matrix

                            </a>

                        </div>

                    </div>

                    <?php
                }
                ?>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>