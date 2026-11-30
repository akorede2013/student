<?php

require_once "connect.php";

$username = "David";
$password = "david123";

$hashed_password = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$stmt = $conn->prepare(
    "INSERT INTO users (username, password)
     VALUES (?, ?)"
);

$stmt->bind_param(
    "ss",
    $username,
    $hashed_password
);

if ($stmt->execute()) {

    echo "User created successfully.<br>";
    echo "Username: " . $username . "<br>";
    echo "Password: " . $password;

} else {

    echo "Error: " . $stmt->error;

}

$stmt->close();

?>