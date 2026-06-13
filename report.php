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
    "SELECT 
        subjects.subject_name,
        approvals.ia1_status,
        approvals.ia2_status,
        approvals.ia3_status,
        approvals.remarks
     FROM student_subjects
     INNER JOIN subjects
     ON student_subjects.subject_id = subjects.id
     LEFT JOIN approvals
     ON approvals.student_id = student_subjects.student_id
     AND approvals.subject_id = student_subjects.subject_id
     WHERE student_subjects.student_id='$student_id'
     ORDER BY subjects.subject_name ASC"
);

function showStatus($status)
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
        return "<span class='status-review'>Not Reviewed</span>";
    }
}
?>

<div class="dashboard-wrapper">

    <?php include("../includes/sidebar.php"); ?>

    <div class="dashboard-content">

        <div class="welcome-card mb-4">

            <h2>
                Clearance Report
            </h2>

            <p class="mb-0">
                <?php echo $student['name']; ?> |
                <?php echo $student['usn']; ?> |
                <?php echo $student['department_name']; ?> |
                Semester <?php echo $student['semester']; ?>
            </p>

        </div>

        <div class="info-card">

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                <h4 class="mb-0">
                    Subject-wise IA Status
                </h4>

                <a href="dashboard.php" class="btn btn-soft">
                    Back to Dashboard
                </a>

            </div>

            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>IA1</th>
                            <th>IA2</th>
                            <th>IA3</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        if(mysqli_num_rows($subjects_query) > 0)
                        {
                            while($row = mysqli_fetch_assoc($subjects_query))
                            {
                                ?>

                                <tr>
                                    <td><?php echo $row['subject_name']; ?></td>
                                    <td><?php echo showStatus($row['ia1_status']); ?></td>
                                    <td><?php echo showStatus($row['ia2_status']); ?></td>
                                    <td><?php echo showStatus($row['ia3_status']); ?></td>
                                    <td>
                                        <?php
                                        echo !empty($row['remarks']) ? $row['remarks'] : "-";
                                        ?>
                                    </td>
                                </tr>

                                <?php
                            }
                        }
                        else
                        {
                            ?>

                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No subjects selected.
                                </td>
                            </tr>

                            <?php
                        }
                        ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>