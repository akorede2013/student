<?php

require_once("connect.php");


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $course = trim($_POST["course"]);
    $field = trim($_POST["field"]);
    $class = trim($_POST["class"]);
    $position = trim($_POST["position"]);


    $sql = "INSERT INTO courses
            (course, field, class, position)
            VALUES (?, ?, ?, ?)";


    $stmt = $conn->prepare($sql);


    $stmt->bind_param(
        "ssss",
        $course,
        $field,
        $class,
        $position,
    );


    if ($stmt->execute()) {

        header("Location: courses.php?success=1");

        exit;

    } else {

        $error = "Unable to save courses.";

    }


    $stmt->close();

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

    <title>Add courses - courses Portal</title>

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
            Add courses
        </h1>

        <p>
            Register a new course.
        </p>

    </div>



    <!-- FORM CARD -->

    <div class="form-card">


        <div class="form-card-header">

            <h2>
                course Information
            </h2>

            <p>
                Enter the course's details below.
            </p>

        </div>



        <form action="" method="POST">


            <div class="form-grid">


                <!-- FULL NAME -->

                <div class="form-group">

                    <label for="course">
                        course
                    </label>

                    <input
                        type="text"
                        id="course"
                        name="course"
                        placeholder="Enter course"
                    >

                </div>



                <!-- EMAIL -->

                <div class="form-group">

                    <label for="field">
                        field
                    </label>

                    <input
                        type="field"
                        id="field"
                        name="field"
                        placeholder="Enter field"
                    >

                </div>



                <!-- PHONE -->

                <div class="form-group">

                    <label for="class">
                        class
                    </label>

                    <input
                        type="text"
                        id="class"
                        name="class"
                        placeholder="Enter class"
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

                        <option value="software development">
                            software development
                        </option>

                        <option value="Biotech">
                           Biotech
                        </option>

                        <option value="english">
                            english
                        </option>
						
						<option value="math">
                            math
                        </option>
						
						<option value="sopftware engineering">
                            softeare engineering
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

                        <option value="Male">
                            Male
                        </option>

                        <option value="Female">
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
                        placeholder="Enter position"
                    ></textarea>

                </div>


            </div>



            <!-- FORM ACTIONS -->

            <div class="form-actions">

                <a
                    href="courses.php"
                    class="cancel-button"
                >
                    Cancel
                </a>


                <button
                    type="submit"
                    class="primary-button"
                >
                    Save courses
                </button>

            </div>


        </form>


    </div>


</main>



<script src="js/script.js"></script>


</body>

</html>