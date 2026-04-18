<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['member_id']) && is_numeric($_POST['member_id'])) {
    $memberId = (int) $_POST['member_id'];
    $fname = $conn->real_escape_string($_POST['fname'] ?? '');
    $lname = $conn->real_escape_string($_POST['lname'] ?? '');
    $email = $conn->real_escape_string($_POST['email'] ?? '');
    $updates = [];

    $updates[] = "fname='$fname'";
    $updates[] = "lname='$lname'";
    $updates[] = "email='$email'";

    if (!empty($_POST['pass'])) {
        $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);
        $updates[] = "pass='$pass'";
    }

    $sql = "UPDATE profiles SET " . implode(', ', $updates) . " WHERE member_id = $memberId";

    if ($conn->query($sql) === TRUE) {
        $conn->close();
        header('Location: show-accounts.php?updated=1');
        exit;
    }

    echo 'Update error: ' . $conn->error;
    $conn->close();
    exit;
}

$conn->close();
header('Location: show-accounts.php');
exit;
