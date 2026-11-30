<?php

require_once("connect.php");


/*
==================================================
GET STUDENT ID
==================================================
*/

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;


if ($id <= 0) {

    die("Invalid courses ID.");

}


/*
==================================================
GET STUDENT
==================================================
*/

$stmt = $conn->prepare(
    "SELECT * FROM courses WHERE id = ?"
);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows === 0) {

    die("teacher record not found.");

}


$courses = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        teacher Details - teacher Portal
    </title>

    <link
        rel="stylesheet"
        href="css/style.css"
    >

</head>


<body>


<?php include("includes/sidebar.php"); ?>


<main class="main-content">


    <!-- PAGE HEADER -->

    <div class="page-header">

        <h1>
            course Details
        </h1>

        <p>
            View teacher information.
        </p>

    </div>



    <!-- teachers DETAILS CARD -->

    <div class="details-card">


        <div class="details-header">

            <div class="course-avatar">

                <?php
                echo strtoupper(
                    substr($courses["course"], 0, 1)
                );
                ?>

            </div>


            <div>

                <h2>
                    <?php
                    echo htmlspecialchars(
                        $courses["course"]
                    );
                    ?>
                </h2>

                <span>
                    course ID:
                    <?php echo $courses["id"]; ?>
                </span>

            </div>

        </div>



        <div class="details-grid">


            <div class="detail-item">

                <span>
                    Name
                </span>

                <strong>
                    <?php
                    echo htmlspecialchars(
                        $courses["course"]
                    );
                    ?>
                </strong>

            </div>



            <div class="detail-item">

                <span>
                    field
                </span>

                <strong>
                    <?php
                    echo htmlspecialchars(
                        $courses["field"]
                    );
                    ?>
                </strong>

            </div>



            <div class="detail-item">

                <span>
                    Phone Number
                </span>

                <strong>
                    <?php
                    echo htmlspecialchars(
                        $courses["class"]
                    );
                    ?>
                </strong>

            </div>



            <div class="detail-item">

                <span>
                    position
                </span>

                <strong>
                    <?php
                    echo htmlspecialchars(
                        $courses["position"]
                    );
                    ?>
                </strong>

            </div>



          





        </div>



        <div class="details-actions">

    <a
        href="courses.php"
        class="back-button"
    >
        ← Back to course
    </a>

    <a
        href="editcourse.php?id=<?php echo $courses['id']; ?>"
        class="primary-button"
    >
        Edit course
    </a>


    <a
        href="deletecourses.php?id=<?php echo $courses['id']; ?>"
        class="delete-button"
        onclick="return confirm('Are you sure you want to delete this course?');"
    >
        Delete course
    </a>

</div>
        </div>


    </div>


</main>



<script src="js/script.js"></script>


</body>

</html>