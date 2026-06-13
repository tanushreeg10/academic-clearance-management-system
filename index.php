<?php include("includes/header.php"); ?>

<div class="container py-5">

    <div class="text-center mb-5">

        <h1 class="hero-title">
            Academic Clearance
            Management System
        </h1>

        <p class="hero-subtitle">
            Smart Academic Approval Portal
        </p>

        <span class="badge rounded-pill px-3 py-2"
            style="
            background:#ede9fe;
            color:#5b21b6;
            font-size:14px;">
            Smart Faculty-Based Approval System
        </span>

    </div>

    <div class="row g-4 mb-5">

        <div class="col-xl-4 col-lg-4 col-md-6">

            <div class="portal-card p-4 text-center h-100">

                <div class="icon-circle student-icon mb-4">
                    <i class="fas fa-user-graduate fa-2x"></i>
                </div>

                <h4>Student Portal</h4>

                <p class="text-muted">
                    Register, login and track your
                    academic clearance status.
                </p>

                <a href="student/login.php"
                   class="btn btn-primary-custom">
                   Student Login
                </a>

            </div>

        </div>

        <div class="col-xl-4 col-lg-4 col-md-6">

            <div class="portal-card p-4 text-center h-100">

                <div class="icon-circle faculty-icon mb-4">
                    <i class="fas fa-chalkboard-teacher fa-2x"></i>
                </div>

                <h4>Faculty Portal</h4>

                <p class="text-muted">
                    Approve or reject IA records
                    for your assigned students.
                </p>

                <a href="faculty/login.php"
                   class="btn btn-primary-custom">
                   Faculty Login
                </a>

            </div>

        </div>

        <div class="col-xl-4 col-lg-4 col-md-12">

            <div class="portal-card p-4 text-center h-100">

                <div class="icon-circle admin-icon mb-4">
                    <i class="fas fa-user-shield fa-2x"></i>
                </div>

                <h4>Admin Portal</h4>

                <p class="text-muted">
                    Manage departments,
                    faculty and reports.
                </p>

                <a href="admin/login.php"
                   class="btn btn-primary-custom">
                   Admin Login
                </a>

            </div>

        </div>

    </div>



</div>

<?php include("includes/footer.php"); ?>