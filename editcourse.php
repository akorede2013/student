<?php

require_once("connect.php");


/*
==================================================
GET STUDENT ID
==================================================
*/

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;


if ($id <= 0) {

    die("Invalid course ID.");

}


/*
==================================================
UPDATE STUDENT
==================================================
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $course = trim($_POST["course"]);
    $field = trim($_POST["field"]);
    $class = trim($_POST["class"]);
    $position = trim($_POST["position"]);


    $update = $conn->prepare(
        "UPDATE courses
         SET
            course = ?,
            field = ?,
            class = ?,
            position = ?
         WHERE id = ?"
    );


    $update->bind_param(
        "ssssi",
        $course,
        $field,
        $class,
        $position,
        $id
    );


    if ($update->execute()) {

        header(
            "Location: coursesdetail.php?id=" . $id . "&updated=1"
        );

        exit;

    } else {

        $error = "Unable to update teachers.";

    }


    $update->close();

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
        Edit teacher - teacher Portal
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
            Edit course
        </h1>

        <p>
            Update course information.
        </p>

    </div>



    <!-- FORM CARD -->

    <div class="form-card">


        <div class="form-card-header">

            <h2>
                teachers Information
            </h2>

            <p>
                Update the teachers's details below.
            </p>

        </div>



        <form action="" method="POST">


            <div class="form-grid">


                <!-- FULL NAME -->

                <div class="form-group">

                    <label for="courses">
                        course
                    </label>

                    <input
                        type="text"
                        id="course"
                        name="course"
                        value="<?php echo htmlspecialchars($courses['course']); ?>"
                    >

                </div>



                <!-- EMAIL -->

                <div class="form-group">

                    <label for="field">
                        field
                    </label>

                    <input
                        type="text"
                        id="field"
                        name="field"
                        value="<?php echo htmlspecialchars($courses['field']); ?>"
                    >

                </div>



                <!-- PHONE -->

                <div class="form-group">

                    <label for="class">
                        
                    </label>

                    <input
                        type="text"
                        id="class"
                        name="class"
                        value="<?php echo htmlspecialchars($courses['field']); ?>"
                    >

                </div>



                <!-- COURSE -->

                <div class="form-group">

                    <label for="course">
                        Course
                    </label>

                    <select
                        id="course"
                        name="course"
                    >

                        <option value="">
                            Select course
                        </option>

                        <option
                            value="software development"
                            <?php echo ($courses['course'] === 'software development') ? 'selected' : ''; ?>
                        >
                            software development
                        </option>

                        <option
                            value="Bio tech"
                            <?php echo ($courses['course'] === 'bio tech') ? 'selected' : ''; ?>
                        >
                            bio tech
                        </option>

                        <option
                            value="Software Engineering"
                            <?php echo ($courses['course'] === 'Software Engineering') ? 'selected' : ''; ?>
                        >
                            Software Engineering
                        </option>
						
						<option
                            value="english"
                            <?php echo ($courses['course'] === 'english') ? 'selected' : ''; ?>
                        >
                            english
                        </option>

						<option
                            value="math"
                            <?php echo ($courses['course'] === 'math') ? 'selected' : ''; ?>
                        >
                            math
                        </option>
						
                    </select>

                </div>



                <!-- GENDER -->

                <div class="form-group">

                    <label for="gender">
                        Gender
                    </label>

                    <select
                        id="gender"
                        name="gender"
                    >

                        <option value="">
                            Select gender
                        </option>

                        <option
                            value="Male"
                            <?php echo ($courses['gender'] === 'Male') ? 'selected' : ''; ?>
                        >
                            Male
                        </option>

                        <option
                            value="Female"
                            <?php echo ($teachers['gender'] === 'Female') ? 'selected' : ''; ?>
                        >
                            Female
                        </option>

                    </select>

                </div>

                <!-- ADDRESS -->

                <div class="form-group full-width">

                    <label for="position">
                        position
                    </label>

                    <textarea
                        id="position"
                        name="position"
                        rows="4"
                    ><?php echo htmlspecialchars($courses['position']); ?></textarea>

                </div>



                <!-- STATUS -->

               
     


            </div>



            <!-- FORM ACTIONS -->

            <div class="form-actions">

                <a
                    href="coursesdetail.php?id=<?php echo $courses['id']; ?>"
                    class="cancel-button"
                >
                    Cancel
                </a>


                <button
                    type="submit"
                    class="primary-button"
                >
                    Save Changes
                </button>

            </div>


        </form>


    </div>


</main>



<script src="js/script.js"></script>


</body>

</html>