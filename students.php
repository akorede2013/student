<?php

require_once("connect.php");


$result = $conn->query(
    "SELECT * FROM students ORDER BY id DESC"
);


// =========================================
// STUDENT STATISTICS
// =========================================

$total_students = 0;
$active_students = 0;
$inactive_students = 0;


$stats_result = $conn->query(
    "SELECT
        COUNT(*) AS total,
        SUM(status = 'Active') AS active,
        SUM(status = 'Inactive') AS inactive
     FROM students"
);


if ($stats_result) {

    $stats = $stats_result->fetch_assoc();

    $total_students = (int) $stats["total"];

    $active_students = (int) $stats["active"];

    $inactive_students = (int) $stats["inactive"];

}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Students - Student Portal</title>

    <link
        rel="stylesheet"
        href="css/style.css"
    >

</head>


<body>


<?php include("includes/sidebar.php"); ?>


<main class="main-content">


    <!-- =====================================
         PAGE HEADER
    ====================================== -->

    <div class="page-header students-header">

        <div>

            <h1>
                Students
            </h1>

            <p>
                Manage registered students.
            </p>

        </div>

<form
    method="GET"
    action="students.php"
    class="student-search-form"
>

    <input
        type="text"
        name="search"
        placeholder="Search students..."
        value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
    >

    <button type="submit">
        Search
    </button>

    <?php if (isset($_GET['search']) && $_GET['search'] !== ''): ?>

        <a href="students.php" class="clear-search">
            Clear
        </a>

    <?php endif; ?>

</form>
       <a
    href="exportstudent.php"
    class="primary-button"
>
    Export Students
</a>

<a
    href="add-student.php"
    class="primary-button"
>
    + Add Student
</a>
    </div>



    <!-- =====================================
         STUDENT STATISTICS
    ====================================== -->

    <section class="student-stats">


        <div class="small-stat-card">

            <span>
                Total Students
            </span>
<strong>
    <?php echo $total_students; ?>
</strong>

        </div>


        <div class="small-stat-card">

            <span>
                Active Students
            </span>

            <strong>
    <?php echo $active_students; ?>
</strong>

        </div>


        <div class="small-stat-card">

            <span>
                Inactive Students
            </span>

           <strong>
    <?php echo $inactive_students; ?>
</strong>

        </div>


    </section>



    <!-- =====================================
         STUDENT TABLE
    ====================================== -->

    <div class="table-card">


        <div class="table-header">

            <div>

                <h2>
                    Student Records
                </h2>

                <p>
                    List of registered students
                </p>

            </div>


            <input
                type="text"
                class="search-input"
                placeholder="Search student..."
            >

        </div>



        <div class="table-container">


            <table>


                <thead>

                    <tr>

                        <th>
                            #
                        </th>

                        <th>
                            Student Name
                        </th>

                        <th>
                            Email
                        </th>

                        <th>
                            Course
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Action
                        </th>

                    </tr>

                </thead>

<tbody>

<?php if ($result->num_rows > 0): ?>

    <?php while ($student = $result->fetch_assoc()): ?>

        <tr>

            <td>
                <?php echo $student["id"]; ?>
            </td>

            <td>
                <?php echo htmlspecialchars($student["full_name"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($student["email"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($student["course"]); ?>
            </td>

            <td>

                <?php if ($student["status"] === "Active"): ?>

                    <span class="status active-status">
                        Active
                    </span>

                <?php else: ?>

                    <span class="status inactive-status">
                        Inactive
                    </span>

                <?php endif; ?>

            </td>

            <td>

               <a
    href="student-details.php?id=<?php echo $student['id']; ?>"
    class="action-link"
>
    View
</a>

            </td>

        </tr>

    <?php endwhile; ?>

<?php else: ?>

    <tr>

        <td
            colspan="6"
            style="text-align:center;"
        >
            No students found.
        </td>

    </tr>

<?php endif; ?>

</tbody>


            </table>


        </div>


    </div>


</main>



<script src="js/script.js"></script>


</body>

</html>