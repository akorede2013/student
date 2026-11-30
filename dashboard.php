<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION["username"];

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Student Portal | Dashboard</title>

    <link
        rel="stylesheet"
        href="css/style.css"
    >

</head>


<body>


<?php include("includes/sidebar.php"); ?>



<!-- =========================================
     MAIN CONTENT
========================================= -->

<main class="main-content">


    <section class="page-header">

        <h1>
            Dashboard
        </h1>

        <p>
    Welcome, <?php echo htmlspecialchars($username); ?>.
</p>

    </section>



    <!-- =====================================
         STATISTICS
    ====================================== -->

    <section class="stats">


    <!-- =====================================
         DASHBOARD INFORMATION
    ====================================== -->

    <section class="welcome-card">

        <h2>
            Student Management System
        </h2>

        <p>
            Use the sidebar to navigate between
            Students, Teachers, Courses and Settings.
        </p>

    </section>


</main>



<!-- =========================================
     JAVASCRIPT
========================================= -->

<script src="js/script.js"></script>


</body>

</html>