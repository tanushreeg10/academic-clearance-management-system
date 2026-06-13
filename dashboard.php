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

$student_query = mysqli_query(
    $conn,
    "SELECT students.*, departments.department_name
     FROM students
     INNER JOIN departments
     ON students.department_id = departments.id
     WHERE students.id='$student_id'"
);

$student = mysqli_fetch_assoc($student_query);

$subjects_query = mysqli_query(
    $conn,
    "SELECT subject_id
     FROM student_subjects
     WHERE student_id='$student_id'"
);

$total_subjects = mysqli_num_rows($subjects_query);

$has_rejected = false;
$has_pending = false;

mysqli_data_seek($subjects_query, 0);

while($subject = mysqli_fetch_assoc($subjects_query))
{
    $subject_id = $subject['subject_id'];

    $approval_query = mysqli_query(
        $conn,
        "SELECT ia1_status, ia2_status, ia3_status
         FROM approvals
         WHERE student_id='$student_id'
         AND subject_id='$subject_id'"
    );

    if(mysqli_num_rows($approval_query) == 0)
    {
        $has_pending = true;
    }
    else
    {
        $approval = mysqli_fetch_assoc($approval_query);

        if(
            $approval['ia1_status'] == "rejected" ||
            $approval['ia2_status'] == "rejected" ||
            $approval['ia3_status'] == "rejected"
        )
        {
            $has_rejected = true;
        }

        if(
            $approval['ia1_status'] == NULL ||
            $approval['ia2_status'] == NULL ||
            $approval['ia3_status'] == NULL
        )
        {
            $has_pending = true;
        }
    }
}

if($has_rejected)
{
    $final_status = "rejected";
}
elseif($has_pending)
{
    $final_status = "pending";
}
else
{
    $final_status = "approved";
}

function showDashboardStatus($status)
{
    if($status == "approved")
    {
        return "<span class='status-approved'>Approved</span>";
    }
    elseif($status == "rejected")
    {
        return "<span class='status-rejected'>Rejected</span>";
    }
    else
    {
        return "<span class='status-review'>Pending</span>";
    }
}
?>

<div class="dashboard-wrapper">

    <?php include("../includes/sidebar.php"); ?>

    <div class="dashboard-content">

        <div class="welcome-card mb-4">

            <h2>
                Welcome, <?php echo $student['name']; ?> 👋
            </h2>

            <p class="mb-0">
                USN: <?php echo $student['usn']; ?> |
                Department: <?php echo $student['department_name']; ?> |
                Semester: <?php echo $student['semester']; ?>
            </p>

        </div>

        <div class="row g-4 mb-4">

            <div class="col-xl-4 col-lg-4 col-md-6">

                <div class="info-card">

                    <h5>Selected Subjects</h5>

                    <h3 class="mt-2">
                        <?php echo $total_subjects; ?>
                    </h3>

                    <p class="text-muted mb-0">
                        Subjects opted by you
                    </p>

                </div>

            </div>

            <div class="col-xl-4 col-lg-4 col-md-6">

                <div class="info-card">

                    <h5>Current Status</h5>

                    <?php echo showDashboardStatus($final_status); ?>

                    <p class="text-muted mt-3 mb-0">
                        Based on faculty IA approvals
                    </p>

                </div>

            </div>

            <div class="col-xl-4 col-lg-4 col-md-12">

                <div class="info-card">

                    <h5>Clearance Result</h5>

                    <?php echo showDashboardStatus($final_status); ?>

                    <p class="text-muted mt-3 mb-0">
                        Final clearance status
                    </p>

                </div>

            </div>

        </div>

        <div class="info-card">

            <h4 class="mb-3">
                Quick Actions
            </h4>

            <div class="row g-3">

                <div class="col-xl-6 col-lg-6 col-md-12">

                    <a
                    href="profile.php"
                    class="btn btn-soft w-100">

                        View My Profile

                    </a>

                </div>

                <div class="col-xl-6 col-lg-6 col-md-12">

                    <a
                    href="report.php"
                    class="btn btn-primary-custom w-100">

                        View Clearance Report

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>