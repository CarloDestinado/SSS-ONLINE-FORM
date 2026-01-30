<?php
session_start();
require_once 'config.php';

if (!isset($_GET['id'])) {
    $_SESSION['error'] = 'Invalid request.';
    header('Location: read.php');
    exit;
}

$id = (int)$_GET['id'];

// Fetch applicant
$query = "SELECT a.*, ad.*, ap.*, sp.*, ch.* 
          FROM applicants a
          LEFT JOIN applicant_addresses ad ON a.applicant_id = ad.applicant_id
          LEFT JOIN applicant_parents ap ON a.applicant_id = ap.applicant_id
          LEFT JOIN applicant_spouse sp ON a.applicant_id = sp.applicant_id
          LEFT JOIN applicant_children ch ON a.applicant_id = ch.applicant_id
          WHERE a.applicant_id = $id";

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
    <title>View Record Detail - SSS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <style>
        .detail-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .detail-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 15px;
        }
        .detail-field {
            padding: 10px;
            border: 1px solid #eee;
            border-radius: 4px;
        }
        .detail-label {
            font-weight: bold;
            color: #003366;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .detail-value {
            color: #333;
            font-size: 14px;
        }
        .action-buttons {
            margin: 20px 0;
            display: flex;
            gap: 10px;
        }
        .action-buttons a, .action-buttons button {
            padding: 10px 20px;
            text-decoration: none;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-edit {
            background: #4CAF50;
            color: white;
        }
        .btn-delete {
            background: #f44336;
            color: white;
        }
        .btn-back {
            background: #666;
            color: white;
        }
        .section-title {
            background: #003366;
            color: white;
            padding: 15px;
            margin: 20px 0 10px 0;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
        }
    </style>
</head>

<body>
<?php include 'navigation.php'; ?>

<div class="container">
    <h1>Record Detail - <?php echo htmlspecialchars($data['first_name'] . ' ' . $data['last_name']); ?></h1>

    <div class="action-buttons">
        <a href="update.php?id=<?php echo $id; ?>" class="btn btn-secondary btn-edit">✎ Edit Record</a>
        <a href="delete.php?id=<?php echo $id; ?>" class="btn btn-danger btn-delete" onclick="return confirm('Are you sure?')">🗑 Delete Record</a>
        <a href="read.php" class="btn btn-secondary btn-back">← Back to Records</a>
    </div>

    <div class="detail-container">
        <div class="section-title">Personal Information</div>
        <div class="detail-row">
            <div class="detail-field">
                <div class="detail-label">Last Name</div>
                <div class="detail-value"><?php echo htmlspecialchars($data['last_name']); ?></div>
            </div>
            <div class="detail-field">
                <div class="detail-label">First Name</div>
                <div class="detail-value"><?php echo htmlspecialchars($data['first_name']); ?></div>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-field">
                <div class="detail-label">Middle Name</div>
                <div class="detail-value"><?php echo htmlspecialchars($data['middle_name'] ?? 'N/A'); ?></div>
            </div>
            <div class="detail-field">
                <div class="detail-label">Suffix</div>
                <div class="detail-value"><?php echo htmlspecialchars($data['suffix'] ?? 'N/A'); ?></div>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-field">
                <div class="detail-label">Date of Birth</div>
                <div class="detail-value"><?php echo $data['dob']; ?></div>
            </div>
            <div class="detail-field">
                <div class="detail-label">Sex</div>
                <div class="detail-value"><?php echo htmlspecialchars($data['sex']); ?></div>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-field">
                <div class="detail-label">Civil Status</div>
                <div class="detail-value"><?php echo htmlspecialchars($data['civil_status']); ?></div>
            </div>
            <div class="detail-field">
                <div class="detail-label">Nationality</div>
                <div class="detail-value"><?php echo htmlspecialchars($data['nationality']); ?></div>
            </div>
        </div>

        <div class="section-title">Contact Information</div>
        <div class="detail-row">
            <div class="detail-field">
                <div class="detail-label">Mobile</div>
                <div class="detail-value"><?php echo htmlspecialchars($data['mobile']); ?></div>
            </div>
            <div class="detail-field">
                <div class="detail-label">Email</div>
                <div class="detail-value"><?php echo htmlspecialchars($data['email']); ?></div>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-field">
                <div class="detail-label">Telephone</div>
                <div class="detail-value"><?php echo htmlspecialchars($data['telephone'] ?? 'N/A'); ?></div>
            </div>
            <div class="detail-field">
                <div class="detail-label">TIN</div>
                <div class="detail-value"><?php echo htmlspecialchars($data['tin'] ?? 'N/A'); ?></div>
            </div>
        </div>

        <div class="section-title">Address Information</div>
        <div class="detail-row">
            <div class="detail-field">
                <div class="detail-label">City</div>
                <div class="detail-value"><?php echo htmlspecialchars($data['address_city'] ?? 'N/A'); ?></div>
            </div>
            <div class="detail-field">
                <div class="detail-label">Province</div>
                <div class="detail-value"><?php echo htmlspecialchars($data['address_province'] ?? 'N/A'); ?></div>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-field">
                <div class="detail-label">Submission Date</div>
                <div class="detail-value"><?php echo date('M d, Y H:i A', strtotime($data['submission_date'])); ?></div>
            </div>
            <div class="detail-field">
                <div class="detail-label">Last Updated</div>
                <div class="detail-value"><?php echo date('M d, Y H:i A', strtotime($data['updated_date'])); ?></div>
            </div>
        </div>
    </div>

    <div class="action-buttons">
        <a href="update.php?id=<?php echo $id; ?>" class="btn btn-secondary btn-edit">✎ Edit Record</a>
        <a href="delete.php?id=<?php echo $id; ?>" class="btn btn-danger btn-delete" onclick="return confirm('Are you sure?')">🗑 Delete Record</a>
        <a href="read.php" class="btn btn-secondary btn-back">← Back to Records</a>
    </div>

</div>

</body>
</html>
