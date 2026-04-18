<?php
require 'connect.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $memberId = (int) $_GET['id'];
    $sql = "DELETE FROM profiles WHERE member_id = $memberId";

    if ($conn->query($sql) === TRUE) {
        $conn->close();
        header('Location: show-accounts.php?deleted=1');
        exit;
    }

    echo 'Delete error: ' . $conn->error;
    $conn->close();
    exit;
}

$conn->close();
echo 'Invalid member ID.';
exit;
