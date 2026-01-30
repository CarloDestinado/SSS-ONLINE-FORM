<?php
session_start();
require_once 'config.php';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10;
$offset = ($page - 1) * $records_per_page;

// Search functionality
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_query = '';
if ($search !== '') {
    // Escape input safely for LIKE queries
    $s_esc = mysqli_real_escape_string($conn, $search);
    $like = "%$s_esc%";

    // Match against first, middle, last, email and common full-name combinations
    $conds = [
        "last_name LIKE '$like'",
        "first_name LIKE '$like'",
        "middle_name LIKE '$like'",
        "email LIKE '$like'",
        "CONCAT(first_name, ' ', last_name) LIKE '$like'",
        "CONCAT(last_name, ' ', first_name) LIKE '$like'",
        "CONCAT(first_name, ' ', middle_name, ' ', last_name) LIKE '$like'"
    ];

    // If the user entered multiple words, search each part individually too (e.g. "John Doe")
    if (strpos($s_esc, ' ') !== false) {
        $parts = array_filter(array_map('trim', explode(' ', $s_esc)));
        foreach ($parts as $p) {
            $p_esc = mysqli_real_escape_string($conn, $p);
            $p_like = "%$p_esc%";
            $conds[] = "last_name LIKE '$p_like'";
            $conds[] = "first_name LIKE '$p_like'";
            $conds[] = "middle_name LIKE '$p_like'";
        }
    }

    $search_query = 'WHERE (' . implode(' OR ', $conds) . ')';
}

// Count total records
$count_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM applicants $search_query");
$count_row = mysqli_fetch_assoc($count_result);
$total_records = $count_row['total'];
$total_pages = ceil($total_records / $records_per_page);

// Fetch records
$query = "SELECT applicant_id, last_name, first_name, middle_name, email, mobile, dob, submission_date 
          FROM applicants 
          $search_query 
          ORDER BY submission_date DESC 
          LIMIT $offset, $records_per_page";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Records - SSS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <style>
        .search-box {
            margin: 20px 0;
            display: flex;
            gap: 10px;
        }
        .search-box input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .search-box button {
            padding: 10px 20px;
            background: #0066cc;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table th {
            background-color: #003366;
            color: white;
            padding: 12px;
            text-align: left;
        }
        table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        table tr:hover {
            background-color: #f5f5f5;
        }
        .action-btn {
            display: inline-block;
            padding: 6px 12px;
            margin: 2px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
        }
        .edit-btn {
            background-color: #4CAF50;
            color: white;
        }
        .view-btn {
            background-color: #0066cc;
            color: white;
        }
        .delete-btn {
            background-color: #f44336;
            color: white;
        }
        .pagination {
            margin: 20px 0;
            text-align: center;
        }
        .pagination a, .pagination span {
            padding: 8px 12px;
            margin: 0 4px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-decoration: none;
            color: #0066cc;
        }
        .pagination a:hover {
            background-color: #0066cc;
            color: white;
        }
        .pagination .current {
            background-color: #0066cc;
            color: white;
            border-color: #0066cc;
        }
        .no-results {
            text-align: center;
            padding: 20px;
            color: #666;
        }
    </style>
</head>

<body>
<?php include 'navigation.php'; ?>

<div class="container">
    <h1>View All Records</h1>

    <?php
    if (isset($_SESSION['success'])) {
        echo '<div style="color: green; background-color: #e6ffe6; padding: 10px; margin: 10px 0; border: 1px solid #99ff99; border-radius: 4px;">';
        echo $_SESSION['success'];
        echo '</div>';
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        echo '<div style="color: red; background-color: #ffe6e6; padding: 10px; margin: 10px 0; border: 1px solid #ff9999; border-radius: 4px;">';
        echo $_SESSION['error'];
        echo '</div>';
        unset($_SESSION['error']);
    }
    ?>

    <!-- Search -->
    <div class="search-box">
        <form method="GET" style="display: flex; gap: 10px; flex: 1;">
            <input type="text" name="search" placeholder="Search by name or email..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
            <?php if ($search): ?>
                <a href="read.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if ($total_records > 0): ?>
        <p>Total Records: <strong><?php echo $total_records; ?></strong></p>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Date of Birth</th>
                    <th>Submitted</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['applicant_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['last_name'] . ', ' . $row['first_name'] . ' ' . $row['middle_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['mobile']); ?></td>
                        <td><?php echo $row['dob']; ?></td>
                        <td><?php echo date('M d, Y', strtotime($row['submission_date'])); ?></td>
                        <td class="actions-column">
                            <div class="actions">
                                <a href="view_detail.php?id=<?php echo $row['applicant_id']; ?>" class="btn btn-sm action-btn view-btn">View</a>
                                <a href="update.php?id=<?php echo $row['applicant_id']; ?>" class="btn btn-sm action-btn edit-btn">Edit</a>
                                <a href="delete.php?id=<?php echo $row['applicant_id']; ?>" class="btn btn-sm btn-danger action-btn delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="read.php?page=1<?php echo $search ? '&search=' . urlencode($search) : ''; ?>">First</a>
                <a href="read.php?page=<?php echo $page - 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>">Previous</a>
            <?php endif; ?>

            <?php
            $start_page = max(1, $page - 2);
            $end_page = min($total_pages, $page + 2);

            for ($i = $start_page; $i <= $end_page; $i++):
            ?>
                <?php if ($i == $page): ?>
                    <span class="current"><?php echo $i; ?></span>
                <?php else: ?>
                    <a href="read.php?page=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>"><?php echo $i; ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <a href="read.php?page=<?php echo $page + 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>">Next</a>
                <a href="read.php?page=<?php echo $total_pages; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>">Last</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="no-results">
            <p>No records found. <a href="create.php">Create a new record</a></p>
        </div>
    <?php endif; ?>

    <hr>
    <a href="create.php" style="padding: 10px 20px; background: #0066cc; color: white; text-decoration: none; border-radius: 4px; display: inline-block;">+ Create New Record</a>

</div>

</body>
</html>
