<?php
require 'connect.php';

$memberId = null;
$fname = '';
$lname = '';
$email = '';
$currentPass = '';
$errorMessage = '';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $memberId = (int) $_GET['id'];
    $sql = "SELECT * FROM profiles WHERE member_id = $memberId";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $fname = htmlspecialchars($row['fname']);
        $lname = htmlspecialchars($row['lname']);
        $email = htmlspecialchars($row['email']);
    } else {
        $errorMessage = 'Account not found.';
    }
} else {
    $errorMessage = 'Invalid account selected.';
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/style.css" />
    <title>GymBros - Update Account</title>
</head>
<body>
    <nav class="nav">
        <div class="nav-logo">
            <img src="images/logo.png" alt="GymBros logo" />
        </div>
        <div class="nav-menu" id="navMenu">
            <ul>
                <li><a class="link active">Account Management</a></li>
            </ul>
        </div>
    </nav>

    <div class="wrapper">
        <div class="page-card">
            <div class="page-title">
                <h1>Update Account</h1>
                <p>Edit this member's details and save changes using the same GymBros style.</p>
                <?php if ($errorMessage): ?>
                    <p class="notice"><?php echo htmlspecialchars($errorMessage); ?></p>
                <?php endif; ?>
            </div>

            <?php if (!$errorMessage): ?>
                <form class="update-form" action="update.php" method="post">
                    <input type="hidden" name="member_id" value="<?php echo $memberId; ?>">

                    <div class="input-box">
                        <input type="text" name="fname" class="input-field" value="<?php echo $fname; ?>" placeholder="First Name" required />
                        <i class="bx bx-user"></i>
                    </div>

                    <div class="input-box">
                        <input type="text" name="lname" class="input-field" value="<?php echo $lname; ?>" placeholder="Last Name" required />
                        <i class="bx bx-user"></i>
                    </div>

                    <div class="input-box">
                        <input type="email" name="email" class="input-field" value="<?php echo $email; ?>" placeholder="Email" required />
                        <i class="bx bx-envelope"></i>
                    </div>

                    <div class="input-box">
                        <input type="password" name="pass" class="input-field" placeholder="Leave blank to keep current password" />
                        <i class="bx bx-lock-alt"></i>
                    </div>

                    <input type="submit" class="submit white-btn" value="Save Changes" />
                </form>
            <?php endif; ?>

            <div class="page-actions">
                <a href="show-accounts.php" class="btn" onclick="window.close(); return false;">Back</a>
            </div>
        </div>
    </div>
</body>
</html>