<?php
session_start();

if(!isset($_SESSION['faculty_id']))
{
    header("Location: login.php");
    exit();
}

include("../includes/db.php");
include("../includes/header.php");

$faculty_id = $_SESSION['faculty_id'];

$subjects_query = mysqli_query(
    $conn,
    "SELECT subjects.*
     FROM faculty_subjects
     INNER JOIN subjects
     ON faculty_subjects.subject_id = subjects.id
     WHERE faculty_subjects.faculty_id='$faculty_id'
     ORDER BY subjects.semester ASC, subjects.subject_name ASC"
);
?>

<div class="dashboard-wrapper">

    <?php include("sidebar.php"); ?>

    <div class="dashboard-content">

        <div class="welcome-card mb-4">

            <h2>My Subjects</h2>

            <p class="mb-0">
                View assigned subjects and manage student approvals.
            </p>

        </div>

        <div class="info-card">

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                <h4 class="mb-0">
                    Assigned Subjects
                </h4>

                <a href="dashboard.php" class="btn btn-soft">
                    Back to Dashboard
                </a>

            </div>

            <div class="row g-4">

                <?php
                if(mysqli_num_rows($subjects_query) > 0)
                {
                    while($subject = mysqli_fetch_assoc($subjects_query))
                    {
                        $subject_id = $subject['id'];

                        $student_count_query = mysqli_query(
                            $conn,
                            "SELECT DISTINCT student_id
                             FROM student_subjects
                             WHERE subject_id='$subject_id'"
                        );

                        $student_count = mysqli_num_rows($student_count_query);

                        $pending_query = mysqli_query(
                            $conn,
                            "SELECT 
                                student_subjects.student_id,
                                approvals.ia1_status,
                                approvals.ia2_status,
                                approvals.ia3_status
                             FROM student_subjects
                             LEFT JOIN approvals
                             ON approvals.student_id = student_subjects.student_id
                             AND approvals.subject_id = student_subjects.subject_id
                             WHERE student_subjects.subject_id='$subject_id'"
                        );

                        $pending_count = 0;

                        while($pending = mysqli_fetch_assoc($pending_query))
                        {
                            if(
                                $pending['ia1_status'] == NULL ||
                                $pending['ia2_status'] == NULL ||
                                $pending['ia3_status'] == NULL
                            )
                            {
                                $pending_count++;
                            }
                        }
                        ?>

                        <div class="col-xl-4 col-lg-4 col-md-6">

                            <div class="info-card h-100">

                                <div class="d-flex justify-content-between align-items-start mb-3">

                                    <h5 class="mb-0">
                                        <?php echo $subject['subject_name']; ?>
                                    </h5>

                                    <span class="status-review">
                                        Sem <?php echo $subject['semester']; ?>
                                    </span>

                                </div>

                                <p class="text-muted mb-2">
                                    Total Students:
                                    <strong><?php echo $student_count; ?></strong>
                                </p>

                                <p class="text-muted mb-3">
                                    Pending Reviews:
                                    <strong><?php echo $pending_count; ?></strong>
                                </p>

                                <a
                                href="subject_students.php?subject_id=<?php echo $subject_id; ?>"
                                class="btn btn-primary-custom w-100">

                                    View Students

                                </a>

                            </div>

                        </div>

                        <?php
                    }
                }
                else
                {
                    ?>

                    <p class="text-muted">
                        No subjects assigned yet.
                    </p>

                    <?php
                }
                ?>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>