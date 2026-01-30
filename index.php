<?php
session_start();
require_once 'config.php';

// Fetch total records
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM applicants");
$row = mysqli_fetch_assoc($result);
$total_records = $row['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SSS Records Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        .card {
            background: #f5f5f5;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            border: 2px solid #ddd;
        }
        .card h2 {
            margin: 0;
            color: #333;
        }
        .card-number {
            font-size: 36px;
            color: #0066cc;
            margin: 10px 0;
            font-weight: bold;
        }
        .card p {
            margin: 10px 0;
            color: #666;
        }
    </style>
</head>

<body>
<?php include 'navigation.php'; ?>

<div class="container">
    <h1>SSS Records Dashboard</h1>
    
    <?php
    if (isset($_SESSION['success'])) {
        echo '<div style="color: green; background-color: #e6ffe6; padding: 10px; margin: 10px 0; border: 1px solid #99ff99; border-radius: 4px;">';
        echo $_SESSION['success'];
        echo '</div>';
        unset($_SESSION['success']);
    }
    ?>

    <div class="dashboard">
        <div class="card">
            <h2>Total Records</h2>
            <div class="card-number"><?php echo $total_records; ?></div>
            <p>All registered applicants</p>
        </div>

        <div class="card">
            <h2>Create New</h2>
            <div class="card-number">+</div>
            <p><a href="create.php" style="color: #0066cc; text-decoration: none;">Add New Record</a></p>
        </div>

        <div class="card">
            <h2>View Records</h2>
            <div class="card-number">📋</div>
            <p><a href="read.php" style="color: #0066cc; text-decoration: none;">Browse All Records</a></p>
        </div>
    </div>

    <hr>
    <h3>Quick Actions</h3>
    <ul>
        <li><a href="create.php">Create a new record</a></li>
        <li><a href="read.php">View all records</a></li>
    </ul>
</div>

</body>
</html>
