<?php

require_once("connect.php");


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $course = trim($_POST["course"]);
    $gender = trim($_POST["gender"]);
    $date_of_birth = trim($_POST["date_of_birth"]);
    $address = trim($_POST["address"]);


    $sql = "INSERT INTO students
            (full_name, email, phone, course, gender, date_of_birth, address)
            VALUES (?, ?, ?, ?, ?, ?, ?)";


    $stmt = $conn->prepare($sql);


    $stmt->bind_param(
        "sssssss",
        $full_name,
        $email,
        $phone,
        $course,
        $gender,
        $date_of_birth,
        $address
    );


    if ($stmt->execute()) {

        header("Location: students.php?success=1");

        exit;

    } else {

        $error = "Unable to save student.";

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

    <title>Add Student - Student Portal</title>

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
            Add Student
        </h1>

        <p>
            Register a new student.
        </p>

    </div>



    <!-- FORM CARD -->

    <div class="form-card">


        <div class="form-card-header">

            <h2>
                Student Information
            </h2>

            <p>
                Enter the student's details below.
            </p>

        </div>



        <form action="" method="POST">


            <div class="form-grid">


                <!-- FULL NAME -->

                <div class="form-group">

                    <label for="full_name">
                        Full Name
                    </label>

                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        placeholder="Enter full name"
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

                        <option value="Computer Science">
                            Computer Science
                        </option>

                        <option value="Information Technology">
                            Information Technology
                        </option>

                        <option value="Software Engineering">
                            Software Engineering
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



                <!-- DATE OF BIRTH -->

                <div class="form-group">

                    <label for="date_of_birth">
                        Date of Birth
                    </label>

                    <input
                        type="date"
                        id="date_of_birth"
                        name="date_of_birth"
                    >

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
                        placeholder="Enter student's address"
                    ></textarea>

                </div>


            </div>



            <!-- FORM ACTIONS -->

            <div class="form-actions">

                <a
                    href="students.php"
                    class="cancel-button"
                >
                    Cancel
                </a>


                <button
                    type="submit"
                    class="primary-button"
                >
                    Save Student
                </button>

            </div>


        </form>


    </div>


</main>



<script src="js/script.js"></script>


</body>

</html>