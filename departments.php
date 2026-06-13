<?php
session_start();

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
    exit();
}

include("../includes/db.php");
include("../includes/header.php");

$departments = mysqli_query(
    $conn,
    "SELECT * FROM departments ORDER BY department_name ASC"
);
?>

<div class="dashboard-wrapper">

    <?php include("sidebar.php"); ?>

    <div class="dashboard-content">

        <div class="welcome-card mb-4">
            <h2>Departments</h2>
            <p class="mb-0">
                Select a department to view semester-wise clearance status.
            </p>
        </div>

        <div class="info-card">

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <h4 class="mb-0">Department-wise Monitoring</h4>

                <a href="dashboard.php" class="btn btn-soft">
                    Back to Dashboard
                </a>
            </div>

            <div class="row g-4">

                <?php
                while($dept = mysqli_fetch_assoc($departments))
                {
                    ?>

                    <div class="col-xl-4 col-lg-4 col-md-6">

                        <div class="info-card h-100">

                            <h5>
                                <?php echo $dept['department_name']; ?>
                            </h5>

                            <p class="text-muted">
                                View semester-wise student clearance status.
                            </p>

                            <a
                            href="semesters.php?department_id=<?php echo $dept['id']; ?>"
                            class="btn btn-primary-custom">

                                View Semesters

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