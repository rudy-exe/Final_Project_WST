<?php
require 'connect.php';

$successMessage = '';
if (isset($_GET['updated'])) {
    $successMessage = 'Record updated successfully.';
}

if (isset($_GET['deleted'])) {
    $successMessage = 'Record deleted successfully.';
}

$sql = "SELECT * FROM `profiles`";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/style.css" />
    <title>GymBros - Manage Accounts</title>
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
                <h1>Manage Accounts</h1>
                <p>Admin view for GymBros account records. Delete or update accounts in the same theme as the landing page.</p>
                <?php if ($successMessage): ?>
                    <p class="notice"><?php echo htmlspecialchars($successMessage); ?></p>
                <?php endif; ?>
            </div>

            <?php if ($result && $result->num_rows > 0): ?>
                <div class="table-wrap">
                    <table class="account-table">
                        <tr>
                            <th>Id</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Action</th>
                        </tr>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['member_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['fname']); ?></td>
                                <td><?php echo htmlspecialchars($row['lname']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td>••••••••</td>
                                <td>
                                    <a href="delete.php?id=<?php echo urlencode($row['member_id']); ?>">Delete</a>
                                    <a target="_blank" href="form.php?id=<?php echo urlencode($row['member_id']); ?>">Update</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </table>
                </div>
            <?php else: ?>
                <p class="notice">No account records were found.</p>
            <?php endif; ?>

            <div class="page-actions">
                <a href="index.html?logout=1" class="btn white-btn">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
