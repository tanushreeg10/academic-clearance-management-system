<?php

include("../includes/db.php");

if(isset($_POST['department_id']) && isset($_POST['semester']))
{
    $department_id = intval($_POST['department_id']);
    $semester = intval($_POST['semester']);

    $query = mysqli_query(
        $conn,
        "SELECT * FROM subjects
         WHERE department_id='$department_id'
         AND semester='$semester'
         ORDER BY subject_name ASC"
    );

    while($row = mysqli_fetch_assoc($query))
    {
        ?>
        
        <div class="form-check mb-2">
            
            <input
                class="form-check-input"
                type="checkbox"
                name="subjects[]"
                value="<?php echo $row['id']; ?>"
            >

            <label class="form-check-label">
                <?php echo $row['subject_name']; ?>
            </label>

        </div>

        <?php
    }
}
?>