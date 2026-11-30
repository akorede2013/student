<?php

require_once("connect.php");


$result = $conn->query(
    "SELECT * FROM teachers ORDER BY id DESC"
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
     FROM teachers"
);


if ($stats_result) {

    $stats = $stats_result->fetch_assoc();

    $total_teachers = (int) $stats["total"];

    $active_teachers = (int) $stats["active"];

    $inactive_teachers = (int) $stats["inactive"];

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

    <title>teachers - teacher Portal</title>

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
                teachers
            </h1>

            <p>
                Manage registered teachers.
            </p>

        </div>

<form
    method="GET"
    action="teachers.php"
    class="teacher-search-form"
>

    <input
        type="text"
        name="search"
        placeholder="Search teachers..."
        value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
    >

    <button type="submit">
        Search
    </button>

    <?php if (isset($_GET['search']) && $_GET['search'] !== ''): ?>

        <a href="teachers.php" class="clear-search">
            Clear
        </a>

    <?php endif; ?>

</form>
       <a
    href="exportteachers.php"
    class="primary-button"
>
    Export Students
</a>

<a
    href="addteachers.php"
    class="primary-button"
>
    + Add teacher
</a>
    </div>



    <!-- =====================================
         STUDENT STATISTICS
    ====================================== -->

    <section class="student-stats">


        <div class="small-stat-card">

            <span>
                Total teachers
            </span>
<strong>
    <?php echo $total_teachers; ?>
</strong>

        </div>


        <div class="small-stat-card">

            <span>
                Active teachers
            </span>

            <strong>
    <?php echo $active_teachers; ?>
</strong>

        </div>


        <div class="small-stat-card">

            <span>
                Inactive teachers
            </span>

           <strong>
    <?php echo $inactive_teachers; ?>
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
                    teacher Records
                </h2>

                <p>
                    List of registered teacher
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
                            teacher Name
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

    <?php while ($teachers = $result->fetch_assoc()): ?>

        <tr>

            <td>
                <?php echo $teachers["id"]; ?>
            </td>

            <td>
                <?php echo htmlspecialchars($teachers["name"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($teachers["email"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($teachers["course"]); ?>
            </td>

            <td>

                <?php if ($teachers["status"] === "Active"): ?>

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
    href="tachersdetail.php?id=<?php echo $teachers['id']; ?>"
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
            No teacher found.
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