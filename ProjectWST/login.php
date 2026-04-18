<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['pass'];

    $sql = "SELECT pass FROM profiles WHERE email = '$email' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['pass'])) {
            $conn->close();
            header('Location: index.html?login=1');
            exit;
        }
    }

    $conn->close();
    header('Location: index.html?login=0');
    exit;
}

header('Location: index.html');
exit;
