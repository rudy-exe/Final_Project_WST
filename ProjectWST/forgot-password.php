<?php
require 'connect.php';

$email = '';
$errorAlert = '';
$successMessage = '';
$showResetForm = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if ($email === '') {
        $errorAlert = 'Wrong Email!';
    } else {
        $safeEmail = $conn->real_escape_string($email);
        $sql = "SELECT member_id FROM profiles WHERE email = '$safeEmail' LIMIT 1";
        $result = $conn->query($sql);

        if (!$result || $result->num_rows !== 1) {
            $errorAlert = 'Wrong Email!';
        } else {
            $row = $result->fetch_assoc();
            $memberId = (int) $row['member_id'];

            if (isset($_POST['new_pass'])) {
                $newPass = trim($_POST['new_pass']);

                if ($newPass === '') {
                    $errorAlert = 'Please enter a new password.';
                    $showResetForm = true;
                } else {
                    $hashed = password_hash($newPass, PASSWORD_DEFAULT);
                    $updateSql = "UPDATE profiles SET pass = '$hashed' WHERE member_id = $memberId";

                    if ($conn->query($updateSql) === TRUE) {
                        $conn->close();
                        header('Location: index.html?reset=1');
                        exit;
                    } else {
                        $errorAlert = 'Unable to update password. Please try again.';
                        $showResetForm = true;
                    }
                }
            } else {
                $showResetForm = true;
            }
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>GymBros - Forgot Password</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/style.css" />
    <style>
        .forgot-card {
            max-width: 420px;
            margin: 60px auto;
            padding: 32px;
            background: rgba(9, 11, 18, 0.96);
            border-radius: 24px;
            box-shadow: 0 24px 80px rgba(0, 0, 0, 0.2);
        }
        .forgot-card h1 {
            margin-bottom: 18px;
            font-size: 2rem;
            color: #f8f9fa;
        }
        .forgot-card p {
            margin-bottom: 28px;
            color: #cbd5e1;
        }
        .forgot-card .input-box {
            margin-bottom: 18px;
        }
        .forgot-card .submit {
            width: 100%;
        }
        .notice {
            margin-top: 16px;
            color: #ff6b6b;
            text-align: center;
        }
        .success {
            color: #20c997;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php if ($errorAlert): ?>
        <script>alert('<?php echo addslashes($errorAlert); ?>');</script>
    <?php endif; ?>

    <div class="forgot-card">
        <h1>Reset Password</h1>
        <?php if ($successMessage): ?>
            <p class="success"><?php echo htmlspecialchars($successMessage); ?></p>
            <p><a href="index.html">Return to login</a></p>
        <?php else: ?>
            <?php if ($showResetForm): ?>
                <p>Enter your new password for <strong><?php echo htmlspecialchars($email); ?></strong>.</p>
                <form action="forgot-password.php" method="post">
                    <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>" />
                    <div class="input-box">
                        <input type="password" name="new_pass" class="input-field" placeholder="New password" required />
                        <i class="bx bx-lock-alt"></i>
                    </div>
                    <div class="input-box">
                        <input type="submit" class="submit white-btn" value="Update Password" />
                    </div>
                </form>
            <?php else: ?>
                <p>Enter the email associated with your account. If it exists, you can set a new password.</p>
                <form action="forgot-password.php" method="post">
                    <div class="input-box">
                        <input type="email" name="email" class="input-field" placeholder="Email" value="<?php echo htmlspecialchars($email); ?>" required />
                        <i class="bx bx-envelope"></i>
                    </div>
                    <div class="input-box">
                        <input type="submit" class="submit white-btn" value="Continue" />
                    </div>
                </form>
            <?php endif; ?>
        <?php endif; ?>
        <p><a href="index.html">Back to login</a></p>
    </div>
</body>
</html>
