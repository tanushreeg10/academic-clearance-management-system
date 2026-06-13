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
$message = "";

if(!isset($_GET['subject_id']))
{
    header("Location: dashboard.php");
    exit();
}

$subject_id = intval($_GET['subject_id']);

$check_subject = mysqli_query(
    $conn,
    "SELECT subjects.*
     FROM faculty_subjects
     INNER JOIN subjects
     ON faculty_subjects.subject_id = subjects.id
     WHERE faculty_subjects.faculty_id='$faculty_id'
     AND faculty_subjects.subject_id='$subject_id'"
);

if(mysqli_num_rows($check_subject) == 0)
{
    header("Location: dashboard.php");
    exit();
}

$subject = mysqli_fetch_assoc($check_subject);
$allowed_columns = ['ia1_status','ia2_status','ia3_status'];

if(isset($_POST['bulk_update']))
{
    $ia_column = mysqli_real_escape_string($conn, $_POST['ia_column']);
    $status = mysqli_real_escape_string($conn, $_POST['bulk_status']);
    $remarks = mysqli_real_escape_string($conn, $_POST['remarks']);

    if(in_array($ia_column, $allowed_columns))
    {
        $all_students = mysqli_query(
            $conn,
            "SELECT student_id FROM student_subjects
             WHERE subject_id='$subject_id'"
        );

        while($row = mysqli_fetch_assoc($all_students))
        {
            $student_id = $row['student_id'];

            $check = mysqli_query(
                $conn,
                "SELECT id FROM approvals
                 WHERE student_id='$student_id'
                 AND subject_id='$subject_id'"
            );

            if(mysqli_num_rows($check) > 0)
            {
                mysqli_query(
                    $conn,
                    "UPDATE approvals
                     SET $ia_column='$status',
                         remarks='$remarks'
                     WHERE student_id='$student_id'
                     AND subject_id='$subject_id'"
                );
            }
            else
            {
                mysqli_query(
                    $conn,
                    "INSERT INTO approvals
                    (student_id, subject_id, $ia_column, remarks)
                    VALUES
                    ('$student_id','$subject_id','$status','$remarks')"
                );
            }

            $subject_name = $subject['subject_name'];
            $ia_name = strtoupper(str_replace("_status", "", $ia_column));

            $notify_message =
            "Your $ia_name status for $subject_name has been "
            . ucfirst($status) .
            " by faculty.";

            mysqli_query(
                $conn,
                "INSERT INTO notifications (student_id, message)
                 VALUES ('$student_id', '$notify_message')"
            );
        }

        $message = "<div class='alert alert-success'>
                        Bulk update completed successfully.
                    </div>";
    }
}

if(isset($_POST['update_status']))
{
    $student_id = intval($_POST['student_id']);
    $ia_column = mysqli_real_escape_string($conn, $_POST['ia_column']);
    $status = mysqli_real_escape_string($conn, $_POST['update_status']);
    $remarks = mysqli_real_escape_string($conn, $_POST['remarks']);

    if(in_array($ia_column, $allowed_columns))
    {
        $check = mysqli_query(
            $conn,
            "SELECT id FROM approvals
             WHERE student_id='$student_id'
             AND subject_id='$subject_id'"
        );

        if(mysqli_num_rows($check) > 0)
        {
            mysqli_query(
                $conn,
                "UPDATE approvals
                 SET $ia_column='$status',
                     remarks='$remarks'
                 WHERE student_id='$student_id'
                 AND subject_id='$subject_id'"
            );
        }
        else
        {
            mysqli_query(
                $conn,
                "INSERT INTO approvals
                (student_id, subject_id, $ia_column, remarks)
                VALUES
                ('$student_id','$subject_id','$status','$remarks')"
            );
        }

        $subject_name = $subject['subject_name'];
        $ia_name = strtoupper(str_replace("_status", "", $ia_column));

        $notify_message =
        "Your $ia_name status for $subject_name has been "
        . ucfirst($status) .
        " by faculty.";

        mysqli_query(
            $conn,
            "INSERT INTO notifications (student_id, message)
             VALUES ('$student_id', '$notify_message')"
        );

        $message = "<div class='alert alert-success'>
                        Student status updated successfully.
                    </div>";
    }
}

$search = "";

if(isset($_GET['search']))
{
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

$students_query = mysqli_query(
    $conn,
    "SELECT 
        students.id,
        students.name,
        students.usn,
        approvals.ia1_status,
        approvals.ia2_status,
        approvals.ia3_status,
        approvals.remarks
     FROM student_subjects
     INNER JOIN students
     ON student_subjects.student_id = students.id
     LEFT JOIN approvals
     ON approvals.student_id = students.id
     AND approvals.subject_id = student_subjects.subject_id
     WHERE student_subjects.subject_id='$subject_id'
     AND (
        students.name LIKE '%$search%'
        OR students.usn LIKE '%$search%'
     )
     ORDER BY students.usn ASC"
);

function statusBadge($status)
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

    <?php include("sidebar.php"); ?>

    <div class="dashboard-content">

        <div class="welcome-card mb-4">
            <h2><?php echo $subject['subject_name']; ?></h2>
            <p class="mb-0">
                Semester <?php echo $subject['semester']; ?> |
                Student Approval Panel
            </p>
        </div>

        <?php echo $message; ?>

        <div class="info-card mb-4">

            <h4 class="mb-3">Bulk Approval</h4>

            <form method="POST" class="row g-3">

                <div class="col-xl-3 col-lg-3 col-md-6">
                    <select name="ia_column" class="form-select" required>
                        <option value="ia1_status">IA1</option>
                        <option value="ia2_status">IA2</option>
                        <option value="ia3_status">IA3</option>
                    </select>
                </div>

                <div class="col-xl-3 col-lg-3 col-md-6">
                    <select name="bulk_status" class="form-select" required>
                        <option value="approved">Approve Entire Class</option>
                        <option value="rejected">Reject Entire Class</option>
                    </select>
                </div>

                <div class="col-xl-4 col-lg-4 col-md-8">
                    <input
                    type="text"
                    name="remarks"
                    class="form-control"
                    placeholder="Remarks optional">
                </div>

                <div class="col-xl-2 col-lg-2 col-md-4">
                    <button
                    type="submit"
                    name="bulk_update"
                    class="btn btn-primary-custom w-100">
                        Apply
                    </button>
                </div>

            </form>

        </div>

        <div class="info-card mb-4">

            <form method="GET" class="row g-3">

                <input
                type="hidden"
                name="subject_id"
                value="<?php echo $subject_id; ?>">

                <div class="col-xl-9 col-lg-8 col-md-8">
                    <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search student by USN or Name"
                    value="<?php echo $search; ?>">
                </div>

                <div class="col-xl-3 col-lg-4 col-md-4">
                    <button class="btn btn-primary-custom w-100">
                        Search
                    </button>
                </div>

            </form>

        </div>

        <div class="info-card">

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
                <h4 class="mb-0">Students List</h4>

                <a href="dashboard.php" class="btn btn-soft">
                    Back to Dashboard
                </a>
            </div>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>USN</th>
                            <th>Name</th>
                            <th>IA1</th>
                            <th>IA2</th>
                            <th>IA3</th>
                            <th>Update</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        if(mysqli_num_rows($students_query) > 0)
                        {
                            while($student = mysqli_fetch_assoc($students_query))
                            {
                                ?>

                                <tr>
                                    <td><?php echo $student['usn']; ?></td>
                                    <td><?php echo $student['name']; ?></td>
                                    <td><?php echo statusBadge($student['ia1_status']); ?></td>
                                    <td><?php echo statusBadge($student['ia2_status']); ?></td>
                                    <td><?php echo statusBadge($student['ia3_status']); ?></td>

                                    <td style="min-width:430px;">

                                        <form method="POST">

                                            <input
                                            type="hidden"
                                            name="student_id"
                                            value="<?php echo $student['id']; ?>">

                                            <div class="d-flex gap-2 align-items-center flex-wrap">

                                                <select
                                                name="ia_column"
                                                class="form-select"
                                                style="width:100px;"
                                                required>
                                                    <option value="ia1_status">IA1</option>
                                                    <option value="ia2_status">IA2</option>
                                                    <option value="ia3_status">IA3</option>
                                                </select>

                                                <button
                                                type="submit"
                                                name="update_status"
                                                value="approved"
                                                class="approve-btn">
                                                    ✔
                                                </button>

                                                <button
                                                type="submit"
                                                name="update_status"
                                                value="rejected"
                                                class="reject-btn">
                                                    ✖
                                                </button>

                                                <input
                                                type="text"
                                                name="remarks"
                                                class="form-control"
                                                placeholder="Remarks"
                                                style="width:150px;"
                                                value="<?php echo $student['remarks']; ?>">

                                            </div>

                                        </form>

                                    </td>
                                </tr>

                                <?php
                            }
                        }
                        else
                        {
                            ?>

                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    No students found for this subject.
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