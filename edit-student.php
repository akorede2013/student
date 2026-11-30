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
UPDATE STUDENT
==================================================
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $course = trim($_POST["course"]);
    $gender = trim($_POST["gender"]);
    $date_of_birth = trim($_POST["date_of_birth"]);
    $address = trim($_POST["address"]);
    $status = trim($_POST["status"]);


    $update = $conn->prepare(
        "UPDATE students
         SET
            full_name = ?,
            email = ?,
            phone = ?,
            course = ?,
            gender = ?,
            date_of_birth = ?,
            address = ?,
            status = ?
         WHERE id = ?"
    );


    $update->bind_param(
        "ssssssssi",
        $full_name,
        $email,
        $phone,
        $course,
        $gender,
        $date_of_birth,
        $address,
        $status,
        $id
    );


    if ($update->execute()) {

        header(
            "Location: student-details.php?id=" . $id . "&updated=1"
        );

        exit;

    } else {

        $error = "Unable to update student.";

    }


    $update->close();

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
        Edit Student - Student Portal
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
            Edit Student
        </h1>

        <p>
            Update student information.
        </p>

    </div>



    <!-- FORM CARD -->

    <div class="form-card">


        <div class="form-card-header">

            <h2>
                Student Information
            </h2>

            <p>
                Update the student's details below.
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
                        value="<?php echo htmlspecialchars($student['full_name']); ?>"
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
                        value="<?php echo htmlspecialchars($student['email']); ?>"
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
                        value="<?php echo htmlspecialchars($student['phone']); ?>"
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
                            value="Computer Science"
                            <?php echo ($student['course'] === 'Computer Science') ? 'selected' : ''; ?>
                        >
                            Computer Science
                        </option>

                        <option
                            value="Information Technology"
                            <?php echo ($student['course'] === 'Information Technology') ? 'selected' : ''; ?>
                        >
                            Information Technology
                        </option>

                        <option
                            value="Software Engineering"
                            <?php echo ($student['course'] === 'Software Engineering') ? 'selected' : ''; ?>
                        >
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

                        <option
                            value="Male"
                            <?php echo ($student['gender'] === 'Male') ? 'selected' : ''; ?>
                        >
                            Male
                        </option>

                        <option
                            value="Female"
                            <?php echo ($student['gender'] === 'Female') ? 'selected' : ''; ?>
                        >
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
                        value="<?php echo htmlspecialchars($student['date_of_birth']); ?>"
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
                    ><?php echo htmlspecialchars($student['address']); ?></textarea>

                </div>



                <!-- STATUS -->

                <div class="form-group">

                    <label for="status">
                        Status
                    </label>

                    <select
                        id="status"
                        name="status"
                    >

                        <option
                            value="Active"
                            <?php echo ($student['status'] === 'Active') ? 'selected' : ''; ?>
                        >
                            Active
                        </option>

                        <option
                            value="Inactive"
                            <?php echo ($student['status'] === 'Inactive') ? 'selected' : ''; ?>
                        >
                            Inactive
                        </option>

                    </select>

                </div>


            </div>



            <!-- FORM ACTIONS -->

            <div class="form-actions">

                <a
                    href="student-details.php?id=<?php echo $student['id']; ?>"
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