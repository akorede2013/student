<?php

require_once("connect.php");


$result = $conn->query(
    "SELECT * FROM courses ORDER BY id DESC"
);


// =========================================
// STUDENT STATISTICS
// =========================================

$total_courses = 0;
$active_courses = 0;
$inactive_courses = 0;


$field_result = $conn->query(
    "SELECT
        COUNT(*) AS total,
        SUM(field = 'Active') AS active,
        SUM(field = 'Inactive') AS inactive
     FROM courses"
);


if ($field_result) {

    $field = $field_result->fetch_assoc();

    $total_courses = (int) $field["total"];

    $active_courses = (int) $field["active"];

    $inactive_courses = (int) $field["inactive"];

}

?>
<!DOCTYPE html>c
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>courses - courses Portal</title>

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
                courses
            </h1>

            <p>
                Manage registered courses.
            </p>

        </div>

<form
    method="GET"
    action="courses.php"
    class="teacher-search-form"
>

    <input
        type="text"
        name="search"
        placeholder="Search courses..."
        value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
    >

    <button type="submit">
        Search
    </button>

    <?php if (isset($_GET['search']) && $_GET['search'] !== ''): ?>

        <a href="courses.php" class="clear-search">
            Clear
        </a>

    <?php endif; ?>

</form>
       <a
    href="exportcourses.php"
    class="primary-button"
>
    Export courses
</a>

<a
    href="add_courses.php"
    class="primary-button"
>
    + Add course
</a>
    </div>



    <!-- =====================================
         STUDENT STATISTICS
    ====================================== -->

    <section class="student-stats">


        <div class="small-stat-card">

            <span>
                Total courses
            </span>
<strong>
    <?php echo $total_courses; ?>
</strong>

        </div>


        <div class="small-stat-card">

            <span>
                Active courses
            </span>

            <strong>
    <?php echo $active_courses; ?>
</strong>

        </div>


        <div class="small-stat-card">

            <span>
                Inactive courses
            </span>

           <strong>
    <?php echo $inactive_courses; ?>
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
                    courses Records
                </h2>

                <p>
                    List of registered teacher
                </p>

            </div>


            <input
                type="text"
                class="search-input"
                placeholder="Search courses..."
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
                            courses
                        </th>

                        <th>
                            field
                        </th>

                        <th>
                            class
                        </th>

                        <th>
                            position
                        </th>

                        <th>
                            Action
                        </th>

                    </tr>

                </thead>

<tbody>

<?php if ($result->num_rows > 0): ?>

    <?php while ($courses = $result->fetch_assoc()): ?>

        <tr>

            <td>
                <?php echo $courses["id"]; ?>
            </td>

            <td>
                <?php echo htmlspecialchars($courses["course"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($courses["field"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($courses["position"]); ?>
            </td>

            <td>

                <?php if ($courses["field"] === "Active"): ?>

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
    href="coursesdetail.php?id=<?php echo $courses['id']; ?>"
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