<?php
session_start();
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
require_once 'config.php';

if (!isset($_GET['id'])) {
    $_SESSION['error'] = 'Invalid request.';
    header('Location: read.php');
    exit;
}

$id = (int)$_GET['id'];

// Fetch applicant name for confirmation
$query = "SELECT first_name, last_name FROM applicants WHERE applicant_id = $id";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = 'Record not found.';
    header('Location: read.php');
    exit;
}

$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Record - SSS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <style>
        .delete-container {
            background: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 8px;
            padding: 30px;
            margin: 30px 0;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
            text-align: center;
        }
        .delete-container h2 {
            color: #ff6b6b;
            margin-bottom: 20px;
        }
        .delete-container p {
            color: #333;
            margin: 15px 0;
            font-size: 16px;
        }
        .delete-container .warning {
            background: #ffe6e6;
            border-left: 4px solid #ff6b6b;
            padding: 15px;
            margin: 20px 0;
            text-align: left;
            color: #d32f2f;
        }
        .button-group {
            margin-top: 30px;
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        /* Buttons use global .btn classes for consistent sizing and alignment */
        .btn-confirm:hover {
            background: #d32f2f;
        }
        .btn-cancel:hover {
            background: #555;
        }
    </style>
</head>

<body>
<?php include 'navigation.php'; ?>

<div class="container">
    <h1>Delete Record</h1>

    <div class="delete-container">
        <h2>⚠ Confirm Deletion</h2>
        
        <p>You are about to permanently delete the record for:</p>
        <p style="font-weight: bold; font-size: 18px;">
            <?php echo htmlspecialchars($data['first_name'] . ' ' . $data['last_name']); ?>
        </p>

        <div class="warning">
            <strong>Warning:</strong> This action cannot be undone. All associated data including addresses, parents information, spouse information, and employment details will be permanently deleted from the database.
        </div>

        <p>Are you sure you want to delete this record?</p>

        <div class="button-group actions">
            <form method="POST" action="process_crud.php" style="margin: 0;">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="applicant_id" value="<?php echo $id; ?>">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                <button type="submit" class="btn btn-danger btn-confirm">Yes, Delete Permanently</button>
            </form>
            <a href="read.php" class="btn btn-secondary btn-cancel">Cancel</a>
        </div>
    </div>

</div>

</body>
</html>
