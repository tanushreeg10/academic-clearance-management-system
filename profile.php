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
$message = "";

if(isset($_POST['update_profile']))
{
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    mysqli_query(
        $conn,
        "UPDATE students
         SET name='$name',
             email='$email',
             phone='$phone'
         WHERE id='$student_id'"
    );

    $_SESSION['student_name'] = $name;

    $message = "<div class='alert alert-success'>
                    Profile updated successfully.
                </div>";
}

if(isset($_POST['change_password']))
{
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if($new_password != $confirm_password)
    {
        $message = "<div class='alert alert-danger'>
                        Passwords do not match.
                    </div>";
    }
    else
    {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        mysqli_query(
            $conn,
            "UPDATE students
             SET password='$hashed_password'
             WHERE id='$student_id'"
        );

        $message = "<div class='alert alert-success'>
                        Password changed successfully.
                    </div>";
    }
}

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
    "SELECT subjects.subject_name
     FROM student_subjects
     INNER JOIN subjects
     ON student_subjects.subject_id = subjects.id
     WHERE student_subjects.student_id='$student_id'
     ORDER BY subjects.subject_name ASC"
);
?>

<div class="dashboard-wrapper">

    <?php include("../includes/sidebar.php"); ?>

    <div class="dashboard-content">

        <div class="welcome-card mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h2>My Profile</h2>
                <p class="mb-0">
                    View your academic registration details.
                </p>
            </div>

            <button
            class="approve-btn"
            data-bs-toggle="modal"
            data-bs-target="#editProfileModal"
            title="Edit Profile">

                <i class="fas fa-pen"></i>

            </button>

        </div>

            <?php if(!empty($message)) { ?>
                <div id="profile-alert">
            <?php echo $message; ?>
            </div>
            <?php } ?>

        <div class="row g-4">

            <div class="col-xl-5 col-lg-5 col-md-12">

                <div class="info-card text-center">

                    <div class="icon-circle student-icon mb-3">
                        <i class="fas fa-user-graduate fa-2x"></i>
                    </div>

                    <h4>
                        <?php echo $student['name']; ?>
                    </h4>

                    <p class="text-muted mb-1">
                        <?php echo $student['usn']; ?>
                    </p>

                    <span class="status-review">
                        Student
                    </span>

                </div>

            </div>

            <div class="col-xl-7 col-lg-7 col-md-12">

                <div class="info-card">

                    <h4 class="mb-4">
                        Academic Details
                    </h4>

                    <p>
                        <strong>Name:</strong>
                        <?php echo $student['name']; ?>
                    </p>

                    <p>
                        <strong>USN:</strong>
                        <?php echo $student['usn']; ?>
                    </p>

                    <p>
                        <strong>Email:</strong>
                        <?php echo !empty($student['email']) ? $student['email'] : "-"; ?>
                    </p>

                    <p>
                        <strong>Phone:</strong>
                        <?php echo !empty($student['phone']) ? $student['phone'] : "-"; ?>
                    </p>

                    <p>
                        <strong>Department:</strong>
                        <?php echo $student['department_name']; ?>
                    </p>

                    <p>
                        <strong>Semester:</strong>
                        <?php echo $student['semester']; ?>
                    </p>

                    <a href="dashboard.php" class="btn btn-soft mt-2">
                        Back to Dashboard
                    </a>

                </div>

            </div>

            <div class="col-xl-12">

                <div class="info-card">

                    <h4 class="mb-3">
                        Opted Subjects
                    </h4>

                    <div class="row g-3">

                        <?php
                        if(mysqli_num_rows($subjects_query) > 0)
                        {
                            while($subject = mysqli_fetch_assoc($subjects_query))
                            {
                                ?>

                                <div class="col-xl-3 col-lg-4 col-md-6">

                                    <div class="subject-box">
                                        <?php echo $subject['subject_name']; ?>
                                    </div>

                                </div>

                                <?php
                            }
                        }
                        else
                        {
                            ?>

                            <p class="text-muted">
                                No subjects selected.
                            </p>

                            <?php
                        }
                        ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Edit Profile Modal -->

<div class="modal fade" id="editProfileModal" tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content" style="border-radius:25px;border:none;">

            <div class="modal-header register-header" style="margin:0;border-radius:25px 25px 0 0;">

                <div>
                    <h4 class="text-white mb-1">
                        Edit Profile
                    </h4>

                    <p class="text-white mb-0">
                        You can edit only basic personal details.
                    </p>
                </div>

                <button
                type="button"
                class="btn-close btn-close-white"
                data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body p-4">

                <form method="POST">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Name
                            </label>

                            <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="<?php echo $student['name']; ?>"
                            required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                USN
                            </label>

                            <input
                            type="text"
                            class="form-control"
                            value="<?php echo $student['usn']; ?>"
                            readonly>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?php echo $student['email']; ?>">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Phone Number
                            </label>

                            <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="<?php echo $student['phone']; ?>">

                        </div>

                    </div>

                    <button
                    type="submit"
                    name="update_profile"
                    class="btn btn-primary-custom">

                        Save Changes

                    </button>

                </form>

                <hr>

                <h5 class="mb-3">
                    Change Password
                </h5>

                <form method="POST">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                New Password
                            </label>

                            <input
                            type="password"
                            name="new_password"
                            class="form-control"
                            required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Confirm Password
                            </label>

                            <input
                            type="password"
                            name="confirm_password"
                            class="form-control"
                            required>

                        </div>

                    </div>

                    <button
                    type="submit"
                    name="change_password"
                    class="btn btn-primary-custom">

                        Update Password

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>
<script>

setTimeout(function(){

    let alertBox =
    document.getElementById("profile-alert");

    if(alertBox)
    {
        alertBox.style.transition = "0.5s";
        alertBox.style.opacity = "0";

        setTimeout(function(){
            alertBox.remove();
        },500);
    }

},3000);

</script>

<?php include("../includes/footer.php"); ?>