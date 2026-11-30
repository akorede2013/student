<?php

require_once("connect.php");


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $course = trim($_POST["course"]);
    $gender = trim($_POST["gender"]);
    $address = trim($_POST["address"]);


    $sql = "INSERT INTO teachers
            (name, email, phone, course, gender, address)
            VALUES (?, ?, ?, ?, ?, ?)";


    $stmt = $conn->prepare($sql);


    $stmt->bind_param(
        "ssssss",
        $name,
        $email,
        $phone,
        $course,
        $gender,
        $address
    );


    if ($stmt->execute()) {

        header("Location: teachers.php?success=1");

        exit;

    } else {

        $error = "Unable to save teachers.";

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

    <title>Add teachers - teachers Portal</title>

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
            Add teachers
        </h1>

        <p>
            Register a new teacher.
        </p>

    </div>



    <!-- FORM CARD -->

    <div class="form-card">


        <div class="form-card-header">

            <h2>
                teacher Information
            </h2>

            <p>
                Enter the teacher's details below.
            </p>

        </div>



        <form action="" method="POST">


            <div class="form-grid">


                <!-- FULL NAME -->

                <div class="form-group">

                    <label for="name">
                        Name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Enter name"
                    >

                </div>



                <!-- EMAIL -->

                <div class="form-group">

                    <label for="email">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter email address"
                    >

                </div>



                <!-- PHONE -->

                <div class="form-group">

                    <label for="phone">
                        Phone Number
                    </label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        placeholder="Enter phone number"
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

                    <label for="address">
                        Address
                    </label>

                    <textarea
                        id="address"
                        name="address"
                        rows="4"
                        placeholder="Enter teacher's address"
                    ></textarea>

                </div>


            </div>



            <!-- FORM ACTIONS -->

            <div class="form-actions">

                <a
                    href="teachers.php"
                    class="cancel-button"
                >
                    Cancel
                </a>


                <button
                    type="submit"
                    class="primary-button"
                >
                    Save teachers
                </button>

            </div>


        </form>


    </div>


</main>



<script src="js/script.js"></script>


</body>

</html>