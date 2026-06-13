<?php
session_start();

if(!isset($_SESSION['admin_id']))
{
    header("Location: login.php");
    exit();
}

include("../includes/db.php");
include("../includes/header.php");

if(!isset($_GET['department_id']) || !isset($_GET['semester']))
{
    header("Location: dashboard.php");
    exit();
}

$department_id = intval($_GET['department_id']);
$semester = intval($_GET['semester']);

$status_filter = "all";
$search = "";

if(isset($_GET['status']))
{
    $status_filter = $_GET['status'];
}

if(isset($_GET['search']))
{
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

$dept_query = mysqli_query(
    $conn,
    "SELECT * FROM departments
     WHERE id='$department_id'"
);

$department = mysqli_fetch_assoc($dept_query);

$subjects_query = mysqli_query(
    $conn,
    "SELECT * FROM subjects
     WHERE department_id='$department_id'
     AND semester='$semester'
     ORDER BY subject_name ASC"
);

$subjects = [];

while($sub = mysqli_fetch_assoc($subjects_query))
{
    $subjects[] = $sub;
}

$students_query = mysqli_query(
    $conn,
    "SELECT * FROM students
     WHERE department_id='$department_id'
     AND semester='$semester'
     AND (
        name LIKE '%$search%'
        OR usn LIKE '%$search%'
     )
     ORDER BY usn ASC"
);

function matrixStatus($student_id, $subject_id, $conn)
{
    $opted = mysqli_query(
        $conn,
        "SELECT id FROM student_subjects
         WHERE student_id='$student_id'
         AND subject_id='$subject_id'"
    );

    if(mysqli_num_rows($opted) == 0)
    {
        return "not_opted";
    }

    $approval = mysqli_query(
        $conn,
        "SELECT ia1_status, ia2_status, ia3_status
         FROM approvals
         WHERE student_id='$student_id'
         AND subject_id='$subject_id'"
    );

    if(mysqli_num_rows($approval) == 0)
    {
        return "pending";
    }

    $row = mysqli_fetch_assoc($approval);

    if(
        $row['ia1_status'] == "rejected" ||
        $row['ia2_status'] == "rejected" ||
        $row['ia3_status'] == "rejected"
    )
    {
        return "rejected";
    }

    if(
        $row['ia1_status'] == "approved" &&
        $row['ia2_status'] == "approved" &&
        $row['ia3_status'] == "approved"
    )
    {
        return "approved";
    }

    return "pending";
}

function statusBadge($status)
{
    if($status == "approved")
    {
        return "<span class='status-approved'>Approved</span>";
    }

    if($status == "rejected")
    {
        return "<span class='status-rejected'>Rejected</span>";
    }

    if($status == "pending")
    {
        return "<span class='status-review'>Pending</span>";
    }

    return "<span class='text-muted'>—</span>";
}
?>

<div class="dashboard-wrapper">

    <?php include("sidebar.php"); ?>

    <div class="dashboard-content">

        <div class="welcome-card mb-4">

            <h2>
                <?php echo $department['department_name']; ?> -
                Semester <?php echo $semester; ?>
            </h2>

            <p class="mb-0">
                Subject-wise student clearance approval matrix
            </p>

        </div>

        <div class="info-card mb-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <h4 class="mb-0">
                    Filter Students
                </h4>

                <a
                href="semesters.php?department_id=<?php echo $department_id; ?>"
                class="btn btn-soft">

                    Back to Semesters

                </a>

            </div>

            <form method="GET" class="row g-3 mt-2">

                <input
                type="hidden"
                name="department_id"
                value="<?php echo $department_id; ?>">

                <input
                type="hidden"
                name="semester"
                value="<?php echo $semester; ?>">

                <div class="col-xl-4 col-lg-4 col-md-6">

                    <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search by USN or Name"
                    value="<?php echo $search; ?>">

                </div>

                <div class="col-xl-3 col-lg-3 col-md-6">

                    <select
                    name="status"
                    class="form-select">

                        <option value="all"
                        <?php if($status_filter=="all") echo "selected"; ?>>
                            All Students
                        </option>

                        <option value="approved"
                        <?php if($status_filter=="approved") echo "selected"; ?>>
                            Approved
                        </option>

                        <option value="rejected"
                        <?php if($status_filter=="rejected") echo "selected"; ?>>
                            Rejected
                        </option>

                        <option value="pending"
                        <?php if($status_filter=="pending") echo "selected"; ?>>
                            Pending
                        </option>

                    </select>

                </div>

                <div class="col-xl-2 col-lg-2 col-md-6">

                    <button class="btn btn-primary-custom w-100">
                        Apply
                    </button>

                </div>

                <div class="col-xl-2 col-lg-2 col-md-6">

                    <a
                    href="matrix.php?department_id=<?php echo $department_id; ?>&semester=<?php echo $semester; ?>"
                    class="btn btn-soft w-100">

                        Reset

                    </a>

                </div>

            </form>

        </div>

        <div class="info-card">

            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <thead>

                        <tr>

                            <th>USN</th>
                            <th>Name</th>

                            <?php
                            foreach($subjects as $subject)
                            {
                                ?>

                                <th>
                                    <?php echo $subject['subject_name']; ?>
                                </th>

                                <?php
                            }
                            ?>

                            <th>Final Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php
                        $has_data = false;

                        while($student = mysqli_fetch_assoc($students_query))
                        {
                            $has_rejected = false;
                            $has_pending = false;

                            $subject_statuses = [];

                            foreach($subjects as $subject)
                            {
                                $status = matrixStatus(
                                    $student['id'],
                                    $subject['id'],
                                    $conn
                                );

                                $subject_statuses[] = $status;

                                if($status == "rejected")
                                {
                                    $has_rejected = true;
                                }

                                if($status == "pending")
                                {
                                    $has_pending = true;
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

                            if(
                                $status_filter != "all" &&
                                $status_filter != $final_status
                            )
                            {
                                continue;
                            }

                            $has_data = true;
                            ?>

                            <tr>

                                <td>
                                    <?php echo $student['usn']; ?>
                                </td>

                                <td>
                                    <?php echo $student['name']; ?>
                                </td>

                                <?php
                                foreach($subject_statuses as $status)
                                {
                                    ?>

                                    <td>
                                        <?php echo statusBadge($status); ?>
                                    </td>

                                    <?php
                                }
                                ?>

                                <td>
                                    <?php echo statusBadge($final_status); ?>
                                </td>

                            </tr>

                            <?php
                        }

                        if(!$has_data)
                        {
                            ?>

                            <tr>

                                <td
                                colspan="<?php echo count($subjects)+3; ?>"
                                class="text-center text-muted">

                                    No students found.

                                </td>

                            </tr>

                            <?php
                        }
                        ?>

                    </tbody>

                </table>

            </div>

            <div class="mt-3">

                <span class="status-approved">
                    Approved
                </span>

                <span class="status-rejected ms-2">
                    Rejected
                </span>

                <span class="status-review ms-2">
                    Pending
                </span>

                <span class="ms-2 text-muted">
                    — Not Opted
                </span>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>