<?php

require_once("connect.php");


/*
==================================================
GET STUDENT ID
==================================================
*/

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;


if ($id <= 0) {

    die("Invalid teacher ID.");

}


/*
==================================================
GET STUDENT
==================================================
*/

$stmt = $conn->prepare(
    "SELECT * FROM teacher WHERE id = ?"
);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows === 0) {

    die("teacher record not found.");

}


$student = $result->fetch_assoc();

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
            teacher Details
        </h1>

        <p>
            View teacher information.
        </p>

    </div>



    <!-- STUDENT DETAILS CARD -->

    <div class="details-card">


        <div class="details-header">

            <div class="teacher-avatar">

                <?php
                echo strtoupper(
                    substr($teacher["name"], 0, 1)
                );
                ?>

            </div>


            <div>

                <h2>
                    <?php
                    echo htmlspecialchars(
                        $teacher["name"]
                    );
                    ?>
                </h2>

                <span>
                    Student ID:
                    <?php echo $teacher["id"]; ?>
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
                        $student["name"]
                    );
                    ?>
                </strong>

            </div>



            <div class="detail-item">

                <span>
                    Email Address
                </span>

                <strong>
                    <?php
                    echo htmlspecialchars(
                        $student["email"]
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
                        $student["phone"]
                    );
                    ?>
                </strong>

            </div>



            <div class="detail-item">

                <span>
                    Course
                </span>

                <strong>
                    <?php
                    echo htmlspecialchars(
                        $student["course"]
                    );
                    ?>
                </strong>

            </div>



            <div class="detail-item">

                <span>
                    Gender
                </span>

                <strong>
                    <?php
                    echo htmlspecialchars(
                        $teacher["gender"]
                    );
                    ?>
                </strong>

            </div>

            <div class="detail-item full-detail">

                <span>
                    Address
                </span>

                <strong>
                    <?php
                    echo nl2br(
                        htmlspecialchars(
                            $teacher["address"]
                        )
                    );
                    ?>
                </strong>

            </div>



            <div class="detail-item">

                <span>
                    Status
                </span>

                <strong>

                    <?php if ($student["status"] === "Active"): ?>

                        <span class="status active-status">
                            Active
                        </span>

                    <?php else: ?>

                        <span class="status inactive-status">
                            Inactive
                        </span>

                    <?php endif; ?>

                </strong>

            </div>



            <div class="detail-item">

                <span>
                    Registered On
                </span>

                <strong>
                    <?php
                    echo htmlspecialchars(
                        $teacher["created_at"]
                    );
                    ?>
                </strong>

            </div>


        </div>



        <div class="details-actions">

    <a
        href="teachers.php"
        class="back-button"
    >
        ← Back to teachers
    </a>

    <a
        href="edit-student.php?id=<?php echo $teachers['id']; ?>"
        class="primary-button"
    >
        Edit teacher
    </a>


    <a
        href="delete-teacher.php?id=<?php echo $teacher['id']; ?>"
        class="delete-button"
        onclick="return confirm('Are you sure you want to delete this teacher?');"
    >
        Delete teacher
    </a>

</div>
        </div>


    </div>


</main>



<script src="js/script.js"></script>


</body>

</html>