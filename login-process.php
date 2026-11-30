<?php

session_start();

require_once "connect.php";


// =========================================
// CHECK REQUEST
// =========================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: login.php");
    exit();

}


// =========================================
// GET LOGIN DATA
// =========================================

$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";


// =========================================
// VALIDATE INPUT
// =========================================

if ($username === "" || $password === "") {

    die("Username and password are required.");

}


// =========================================
// FIND USER
// =========================================

$stmt = $conn->prepare(
    "SELECT id, username, password
     FROM users
     WHERE username = ?
     LIMIT 1"
);

$stmt->bind_param("s", $username);

$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

$stmt->close();


// =========================================
// CHECK USER AND PASSWORD
// =========================================

if (!$user || !password_verify($password, $user["password"])) {

    die("Invalid username or password.");

}


// =========================================
// CREATE LOGIN SESSION
// =========================================

session_regenerate_id(true);

$_SESSION["user_id"] = $user["id"];

$_SESSION["username"] = $user["username"];


// =========================================
// REDIRECT TO DASHBOARD
// =========================================

header("Location: dashboard.php");

exit();

?>