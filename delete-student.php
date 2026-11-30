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
DELETE STUDENT
==================================================
*/

$stmt = $conn->prepare(
    "DELETE FROM students WHERE id = ?"
);

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    header("Location: students.php?deleted=1");
    exit;

} else {

    die("Unable to delete student.");

}

$stmt->close();

?>