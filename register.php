<?php
session_start();
include("../includes/db.php");

$message = "";

if(isset($_POST['register']))
{
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $usn = mysqli_real_escape_string($conn,$_POST['usn']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $department_id = intval($_POST['department_id']);
    $semester = intval($_POST['semester']);

    if(!isset($_POST['subjects']))
    {
        $message = "<div class='alert alert-danger'>
                        Please select at least one subject.
                    </div>";
    }
    elseif($password != $confirm_password)
    {
        $message = "<div class='alert alert-danger'>
                        Passwords do not match.
                    </div>";
    }
    else
    {
        $check = mysqli_query(
            $conn,
            "SELECT id FROM students
             WHERE usn='$usn'"
        );

        if(mysqli_num_rows($check) > 0)
        {
            $message = "<div class='alert alert-danger'>
                            USN already exists.
                        </div>";
        }
        else
        {
            $hashed_password =
            password_hash($password,PASSWORD_DEFAULT);

            mysqli_query(
                $conn,
                "INSERT INTO students
                (
                    usn,
                    name,
                    password,
                    department_id,
                    semester
                )
                VALUES
                (
                    '$usn',
                    '$name',
                    '$hashed_password',
                    '$department_id',
                    '$semester'
                )"
            );

            $student_id = mysqli_insert_id($conn);

            foreach($_POST['subjects'] as $subject_id)
            {
                $subject_id = intval($subject_id);

                mysqli_query(
                    $conn,
                    "INSERT INTO student_subjects
                    (
                        student_id,
                        subject_id
                    )
                    VALUES
                    (
                        '$student_id',
                        '$subject_id'
                    )"
                );
            }

            $message =
            "<div class='alert alert-success'>
                Registration Successful.
                Redirecting to Login Page...
             </div>";

            echo "
            <script>
            setTimeout(function(){
                window.location='login.php';
            },2000);
            </script>
            ";
        }
    }
}

include("../includes/header.php");
?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-xl-8 col-lg-9">

            <div class="page-card p-4">

                <div class="register-header">

                <h2 class="text-white mb-2">
                    🎓 Student Registration
                </h2>

                <p class="text-white mb-0">
                    Create your Academic Clearance Account
                </p>

                </div>

                <?php echo $message; ?>

                <form method="POST">

                    <div class="row">

                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">

                            <label class="form-label">
                                Name
                            </label>

                            <input
                            type="text"
                            name="name"
                            class="form-control"
                            required>

                        </div>

                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">

                            <label class="form-label">
                                USN
                            </label>

                            <input
                            type="text"
                            name="usn"
                            class="form-control"
                            required>

                        </div>

                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">

                            <label class="form-label">
                                Password
                            </label>

                            <input
                            type="password"
                            name="password"
                            class="form-control"
                            required>

                        </div>

                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">

                            <label class="form-label">
                                Confirm Password
                            </label>

                            <input
                            type="password"
                            name="confirm_password"
                            class="form-control"
                            required>

                        </div>

                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">

                            <label class="form-label">
                                Department
                            </label>

                            <select
                            class="form-select"
                            name="department_id"
                            id="department"
                            required>

                                <option value="">
                                    Select Department
                                </option>

                                <?php

                                $dept = mysqli_query(
                                    $conn,
                                    "SELECT * FROM departments
                                     ORDER BY department_name ASC"
                                );

                                while($d =
                                mysqli_fetch_assoc($dept))
                                {
                                    ?>

                                    <option
                                    value="<?php echo $d['id']; ?>">

                                        <?php
                                        echo $d['department_name'];
                                        ?>

                                    </option>

                                    <?php
                                }
                                ?>

                            </select>

                        </div>

                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">

                            <label class="form-label">
                                Semester
                            </label>

                            <select
                            class="form-select"
                            name="semester"
                            id="semester"
                            required>

                                <option value="">
                                    Select Semester
                                </option>

                                <?php

                                for($i=1;$i<=8;$i++)
                                {
                                    ?>

                                    <option
                                    value="<?php echo $i; ?>">

                                        Semester <?php echo $i; ?>

                                    </option>

                                    <?php
                                }
                                ?>

                            </select>

                        </div>

                    </div>

                    <div class="mb-4">

                        <label class="form-label mb-2">
                            Select Opted Subjects
                        </label>

                        <div
                        id="subject_area"
                        class="border rounded p-3 bg-white">

                            Select Department and Semester
                            to load subjects.

                        </div>

                    </div>

                    <button
                    type="submit"
                    name="register"
                    class="btn btn-primary-custom">

                        Register

                    </button>

                    <a
                    href="login.php"
                    class="btn btn-soft">

                        Login Here

                    </a>

                </form>

            </div>

        </div>

    </div>

</div>

<script>

function loadSubjects()
{
    let department =
    document.getElementById("department").value;

    let semester =
    document.getElementById("semester").value;

    if(department && semester)
    {
        let xhr = new XMLHttpRequest();

        xhr.open(
            "POST",
            "get_subjects.php",
            true
        );

        xhr.setRequestHeader(
            "Content-type",
            "application/x-www-form-urlencoded"
        );

        xhr.onload = function()
        {
            document.getElementById(
                "subject_area"
            ).innerHTML = this.responseText;
        };

        xhr.send(
            "department_id=" +
            department +
            "&semester=" +
            semester
        );
    }
}

document
.getElementById("department")
.addEventListener(
    "change",
    loadSubjects
);

document
.getElementById("semester")
.addEventListener(
    "change",
    loadSubjects
);

</script>

<?php include("../includes/footer.php"); ?>