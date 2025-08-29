<?php
ob_start();
session_start();

// Include necessary files
include 'header-link.php';
include 'nav-bar.php';
include 'header-top-chat.php';

// Check if invalid numbers data exists in session
if (!isset($_SESSION['invalid_numbers'])) {
    $_SESSION['error_message'] = "No invalid numbers data found. Please send an SMS first.";
    header("Location: send-sms.php");
    exit();
}

// Get the invalid numbers data from session
$invalid_numbers = $_SESSION['invalid_numbers'];
$invalid_count = $_SESSION['invalid_count'];

// Check for messages in session
$success_message = '';
$error_message = '';
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invalid Mobile Numbers</title>
    <!-- Include your CSS files here -->
    <style>
        .issue-badge {
            font-size: 0.8rem;
            padding: 3px 6px;
            border-radius: 3px;
        }
        .badge-warning {
            background-color: #ffc107;
            color: #212529;
        }
        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
        .edit-link {
            color: #007bff;
            text-decoration: underline;
        }
        .edit-link:hover {
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Invalid Mobile Numbers (<?php echo $invalid_count; ?>)</h2>
            <div>
                <a href="send-sms.php" class="btn btn-secondary">Back to SMS Page</a>
                <button onclick="window.location.reload()" class="btn btn-info">Refresh List</button>
            </div>
        </div>

        <?php if (count($invalid_numbers) > 0): ?>
        <div class="card mb-4">
            <div class="card-header bg-warning">
                <h5 class="mb-0">Send to Corrected Numbers</h5>
            </div>
            <div class="card-body">
                <form method="post" action="send-sms.php">
                    <input type="hidden" name="resend_mode" value="1">
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="3" required></textarea>
                    </div>
                    <button type="submit" name="SendSms" class="btn btn-primary">Send to Corrected Numbers</button>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Mobile Number</th>
                                <th>Issue</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($invalid_numbers as $invalid): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($invalid['id']); ?></td>
                                <td><?php echo htmlspecialchars($invalid['name']); ?></td>
                                <td><?php echo htmlspecialchars($invalid['number']); ?></td>
                                <td>
                                    <?php 
                                    $number = '88' . preg_replace('/[^0-9]/', '', $invalid['number']);
                                    if (!preg_match('/^8801[3-9]/', $number)) {
                                        echo '<span class="issue-badge badge-warning">Invalid operator code</span>';
                                    } elseif (strlen($number) != 13) {
                                        echo '<span class="issue-badge badge-danger">Incorrect length (' . (strlen($number)-2) . ' digits)</span>';
                                    } else {
                                        echo '<span class="issue-badge badge-danger">Invalid format</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <a href="edit-student.php?id=<?php echo $invalid['id']; ?>" target="_blank" class="edit-link">Edit Student</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-3">
            <a href="send-sms.php" class="btn btn-primary">Back to SMS Page</a>
        </div>
    </div>
</body>
</html>
<?php
ob_end_flush();
?>