<?php
session_start();
include("../includes/db.php");

$message = "";

if(isset($_POST['login']))
{
    $usn = mysqli_real_escape_string(
        $conn,
        $_POST['usn']
    );

    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM students
         WHERE usn='$usn'"
    );

    if(mysqli_num_rows($query) > 0)
    {
        $student =
        mysqli_fetch_assoc($query);

        if(
            password_verify(
                $password,
                $student['password']
            )
        )
        {
            $_SESSION['student_id']
            = $student['id'];

            $_SESSION['student_name']
            = $student['name'];

            $_SESSION['student_usn']
            = $student['usn'];

            header(
                "Location: dashboard.php"
            );
            exit();
        }
        else
        {
            $message =
            "<div class='alert alert-danger'>
                Invalid Password
            </div>";
        }
    }
    else
    {
        $message =
        "<div class='alert alert-danger'>
            Student Not Found
        </div>";
    }
}

include("../includes/header.php");
?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-xl-5 col-lg-6 col-md-8">

            <div class="page-card p-4">

                <div class="register-header">

                    <h2 class="text-white mb-2">
                        🎓 Student Login
                    </h2>

                    <p class="text-white mb-0">
                        Access your ACMS account
                    </p>

                </div>

                <?php echo $message; ?>

                <form method="POST">

                    <div class="mb-3">

                        <label class="form-label">
                            USN
                        </label>

                        <input
                        type="text"
                        name="usn"
                        class="form-control"
                        required>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Password
                        </label>

                        <input
                        type="password"
                        name="password"
                        class="form-control"
                        required>

                    </div>

                    <button
                    type="submit"
                    name="login"
                    class="btn btn-primary-custom">

                        Login
                    </button>

                    <a
                    href="register.php"
                    class="btn btn-soft">

                        Register Here

                    </a>
                    <div class="text-center mt-4">
                        <a href="../index.php" class="text-decoration-none" style="color:#7C3AED;font-weight:600;">
                        ← Back to Home
                        </a>
                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>