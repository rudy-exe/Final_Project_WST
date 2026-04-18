<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = $conn->real_escape_string($_POST['fname']);
    $lname = $conn->real_escape_string($_POST['lname']);
    $email = $conn->real_escape_string($_POST['email']);
    $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO profiles (fname, lname, email, pass) VALUES ('$fname', '$lname', '$email', '$pass')";

    if ($conn->query($sql) === TRUE) {
        $conn->close();
        header('Location: index.html?registered=1');
        exit;
    } else {
        echo "Error: " . $conn->error;
        $conn->close();
    }
} else {
    header('Location: index.html');
    exit;
}
?> 