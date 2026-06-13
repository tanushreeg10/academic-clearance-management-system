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
            <h2>Reports</h2>
            <p class="mb-0">
                Generate department-wise and semester-wise clearance report.
            </p>
        </div>

        <div class="info-card">

            <h4 class="mb-4">
                Select Report Filters
            </h4>

            <form method="GET" action="matrix.php" class="row g-3">

                <div class="col-xl-4 col-lg-4 col-md-6">

                    <label class="form-label">
                        Department
                    </label>

                    <select name="department_id" class="form-select" required>

                        <option value="">
                            Select Department
                        </option>

                        <?php
                        while($dept = mysqli_fetch_assoc($departments))
                        {
                            ?>

                            <option value="<?php echo $dept['id']; ?>">
                                <?php echo $dept['department_name']; ?>
                            </option>

                            <?php
                        }
                        ?>

                    </select>

                </div>

                <div class="col-xl-3 col-lg-3 col-md-6">

                    <label class="form-label">
                        Semester
                    </label>

                    <select name="semester" class="form-select" required>

                        <option value="">
                            Select Semester
                        </option>

                        <?php
                        for($i=1;$i<=8;$i++)
                        {
                            ?>

                            <option value="<?php echo $i; ?>">
                                Semester <?php echo $i; ?>
                            </option>

                            <?php
                        }
                        ?>

                    </select>

                </div>

                <div class="col-xl-3 col-lg-3 col-md-6">

                    <label class="form-label">
                        Status
                    </label>

                    <select name="status" class="form-select">

                        <option value="all">
                            All Students
                        </option>

                        <option value="approved">
                            Approved
                        </option>

                        <option value="rejected">
                            Rejected
                        </option>

                        <option value="pending">
                            Pending
                        </option>

                    </select>

                </div>

                <div class="col-xl-2 col-lg-2 col-md-6 d-flex align-items-end">

                    <button class="btn btn-primary-custom w-100">
                        View Report
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>