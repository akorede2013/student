<?php

require_once("connect.php");


/*
==================================================
GET STUDENT ID
==================================================
*/

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;


if ($id <= 0) {

    die("Invalid student ID.");

}


/*
==================================================
GET STUDENT
==================================================
*/

$stmt = $conn->prepare(
    "SELECT * FROM students WHERE id = ?"
);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows === 0) {

    die("Student record not found.");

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
        Student Details - Student Portal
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
            Student Details
        </h1>

        <p>
            View student information.
        </p>

    </div>



    <!-- STUDENT DETAILS CARD -->

    <div class="details-card">


        <div class="details-header">

            <div class="student-avatar">

                <?php
                echo strtoupper(
                    substr($student["full_name"], 0, 1)
                );
                ?>

            </div>


            <div>

                <h2>
                    <?php
                    echo htmlspecialchars(
                        $student["full_name"]
                    );
                    ?>
                </h2>

                <span>
                    Student ID:
                    <?php echo $student["id"]; ?>
                </span>

            </div>

        </div>



        <div class="details-grid">


            <div class="detail-item">

                <span>
                    Full Name
                </span>

                <strong>
                    <?php
                    echo htmlspecialchars(
                        $student["full_name"]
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
                        $student["gender"]
                    );
                    ?>
                </strong>

            </div>



            <div class="detail-item">

                <span>
                    Date of Birth
                </span>

                <strong>
                    <?php
                    echo htmlspecialchars(
                        $student["date_of_birth"]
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
                            $student["address"]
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
                        $student["created_at"]
                    );
                    ?>
                </strong>

            </div>


        </div>



        <div class="details-actions">

    <a
        href="students.php"
        class="back-button"
    >
        ← Back to Students
    </a>

    <a
        href="edit-student.php?id=<?php echo $student['id']; ?>"
        class="primary-button"
    >
        Edit Student
    </a>


    <a
        href="delete-student.php?id=<?php echo $student['id']; ?>"
        class="delete-button"
        onclick="return confirm('Are you sure you want to delete this student?');"
    >
        Delete Student
    </a>

</div>
        </div>


    </div>


</main>



<script src="js/script.js"></script>


</body>

</html>