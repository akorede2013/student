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
DELETE STUDENT
==================================================
*/

$stmt = $conn->prepare(
    "DELETE FROM teachers WHERE id = ?"
);

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    header("Location: teachers.php?deleted=1");
    exit;

} else {

    die("Unable to delete teachers.");

}

$stmt->close();

?>