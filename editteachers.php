<?php

require_once("connect.php");


/*
==================================================
GET STUDENT ID
==================================================
*/

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;


if ($id <= 0) {

    die("Invalid teachers ID.");

}


/*
==================================================
UPDATE STUDENT
==================================================
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $course = trim($_POST["course"]);
    $gender = trim($_POST["gender"]);
    $address = trim($_POST["address"]);
    $status = trim($_POST["status"]);


    $update = $conn->prepare(
        "UPDATE teachers
         SET
            name = ?,
            email = ?,
            phone = ?,
            course = ?,
            gender = ?,
            address = ?,
            status = ?
         WHERE id = ?"
    );


    $update->bind_param(
        "sssssssi",
        $name,
        $email,
        $phone,
        $course,
        $gender,
        $address,
        $status,
        $id
    );


    if ($update->execute()) {

        header(
            "Location: tachersdetail.php?id=" . $id . "&updated=1"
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
    "SELECT * FROM teachers WHERE id = ?"
);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();


if ($result->num_rows === 0) {

    die("teacher record not found.");

}


$teachers = $result->fetch_assoc();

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
            Edit teacher
        </h1>

        <p>
            Update teacher information.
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

                    <label for="name">
                        Name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?php echo htmlspecialchars($teachers['name']); ?>"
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
                        value="<?php echo htmlspecialchars($teachers['email']); ?>"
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
                        value="<?php echo htmlspecialchars($teachers['phone']); ?>"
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
                            <?php echo ($teachers['course'] === 'software development') ? 'selected' : ''; ?>
                        >
                            software development
                        </option>

                        <option
                            value="Bio tech"
                            <?php echo ($teachers['course'] === 'bio tech') ? 'selected' : ''; ?>
                        >
                            bio tech
                        </option>

                        <option
                            value="Software Engineering"
                            <?php echo ($teachers['course'] === 'Software Engineering') ? 'selected' : ''; ?>
                        >
                            Software Engineering
                        </option>
						
						<option
                            value="english"
                            <?php echo ($teachers['course'] === 'english') ? 'selected' : ''; ?>
                        >
                            english
                        </option>

						<option
                            value="math"
                            <?php echo ($teachers['course'] === 'math') ? 'selected' : ''; ?>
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
                            <?php echo ($teachers['gender'] === 'Male') ? 'selected' : ''; ?>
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

                    <label for="address">
                        Address
                    </label>

                    <textarea
                        id="address"
                        name="address"
                        rows="4"
                    ><?php echo htmlspecialchars($teachers['address']); ?></textarea>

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
                            <?php echo ($teachers['status'] === 'Active') ? 'selected' : ''; ?>
                        >
                            Active
                        </option>

                        <option
                            value="Inactive"
                            <?php echo ($teachers['status'] === 'Inactive') ? 'selected' : ''; ?>
                        >
                            Inactive
                        </option>

                    </select>

                </div>


            </div>



            <!-- FORM ACTIONS -->

            <div class="form-actions">

                <a
                    href="tachersdetail.php?id=<?php echo $teachers['id']; ?>"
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