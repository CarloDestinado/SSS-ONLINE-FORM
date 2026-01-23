<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database configuration
require_once 'config.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize form data
    $data = [];
    
    // Personal Information
    $data['last_name'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['last_name'] ?? '')));
    $data['first_name'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['first_name'] ?? '')));
    $data['middle_name'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['middle_name'] ?? '')));
    $data['suffix'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['suffix'] ?? '')));
    $data['dob'] = mysqli_real_escape_string($conn, trim($_POST['dob'] ?? ''));
    $data['sex'] = mysqli_real_escape_string($conn, trim($_POST['sex'] ?? ''));
    $data['civil_status'] = mysqli_real_escape_string($conn, trim($_POST['civil_status'] ?? ''));
    $data['tin'] = mysqli_real_escape_string($conn, trim($_POST['tin'] ?? ''));
     $data['nationality'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['nationality'] ?? '')));
    $data['religion'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['religion'] ?? '')));
    $data['place_of_birth'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['place_of_birth'] ?? '')));
    
    // Home Address
    $data['address_unit'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['address_unit'] ?? '')));
    $data['address_street'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['address_street'] ?? '')));
    $data['address_subdivision'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['address_subdivision'] ?? '')));
    $data['address_barangay'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['address_barangay'] ?? '')));
    $data['address_city'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['address_city'] ?? '')));
    $data['address_province'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['address_province'] ?? '')));
    $data['address_country'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['address_country'] ?? '')));
    $data['address_zip'] = mysqli_real_escape_string($conn, trim($_POST['address_zip'] ?? ''));
    $data['same_as_home_address'] = isset($_POST['same_as_home_address']) ? 1 : 0;
    
    // Contact Information
    $data['mobile'] = mysqli_real_escape_string($conn, trim($_POST['mobile'] ?? ''));
    $data['email'] = mysqli_real_escape_string($conn, strtolower(trim($_POST['email'] ?? '')));
    $data['telephone'] = mysqli_real_escape_string($conn, trim($_POST['telephone'] ?? ''));
    
    // Parents Information
    $data['father_last_name'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['father_last_name'] ?? '')));
    $data['father_first_name'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['father_first_name'] ?? '')));
    $data['father_middle_name'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['father_middle_name'] ?? '')));
    $data['father_suffix'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['father_suffix'] ?? '')));
    
    $data['mother_last_name'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['mother_last_name'] ?? '')));
    $data['mother_first_name'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['mother_first_name'] ?? '')));
    $data['mother_middle_name'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['mother_middle_name'] ?? '')));
    $data['mother_suffix'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['mother_suffix'] ?? '')));
    
    // Spouse Information
    $data['spouse_last_name'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['spouse_last_name'] ?? '')));
    $data['spouse_first_name'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['spouse_first_name'] ?? '')));
    $data['spouse_middle_name'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['spouse_middle_name'] ?? '')));
    $data['spouse_suffix'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['spouse_suffix'] ?? '')));
    $data['spouse_dob'] = mysqli_real_escape_string($conn, trim($_POST['spouse_dob'] ?? ''));
    
    // Child Information
    $data['child1_last_name'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['child1_last_name'] ?? '')));
    $data['child1_first_name'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['child1_first_name'] ?? '')));
    $data['child1_middle_name'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['child1_middle_name'] ?? '')));
    $data['child1_suffix'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['child1_suffix'] ?? '')));
    $data['child1_dob'] = mysqli_real_escape_string($conn, trim($_POST['child1_dob'] ?? ''));
    $data['child1_relationship'] = mysqli_real_escape_string($conn, trim($_POST['child1_relationship'] ?? ''));
    
    // Employment Information
    $data['se_profession'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['se_profession'] ?? '')));
    $data['se_year_started'] = mysqli_real_escape_string($conn, trim($_POST['se_year_started'] ?? ''));
    $data['se_monthly_earnings'] = mysqli_real_escape_string($conn, trim($_POST['se_monthly_earnings'] ?? ''));
    
    $data['ofw_foreign_address'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['ofw_foreign_address'] ?? '')));
    $data['ofw_monthly_earnings'] = mysqli_real_escape_string($conn, trim($_POST['ofw_monthly_earnings'] ?? ''));
    
    $data['nws_spouse_sss'] = mysqli_real_escape_string($conn, trim($_POST['nws_spouse_sss'] ?? ''));
    $data['nws_spouse_income'] = mysqli_real_escape_string($conn, trim($_POST['nws_spouse_income'] ?? ''));
    $data['flexi_fund'] = mysqli_real_escape_string($conn, trim($_POST['flexi_fund'] ?? ''));
    
    // Certification
    $data['printed_name'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['printed_name'] ?? '')));
    $data['certification_date'] = mysqli_real_escape_string($conn, trim($_POST['certification_date'] ?? ''));
    $data['additional_sheet'] = isset($_POST['additional_sheet']) ? 1 : 0;
    
    // Server-side validation
    $errors = [];
    
    // Required fields validation
    $requiredFields = [
        'last_name' => 'Last Name',
        'first_name' => 'First Name',
        'dob' => 'Date of Birth',
        'sex' => 'Sex',
        'civil_status' => 'Civil Status',
        'nationality' => 'Nationality',
        'place_of_birth' => 'Place of Birth',
        'address_city' => 'City/Municipality',
        'address_province' => 'Province',
        'address_zip' => 'ZIP Code',
        'mobile' => 'Mobile Number',
        'email' => 'Email Address'
    ];
    
    foreach ($requiredFields as $field => $label) {
        if (empty($data[$field])) {
            $errors[] = "$label is required";
        }
    }
    
    // Email validation
    if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    // Mobile validation (Philippines format)
    if (!empty($data['mobile'])) {
        $mobile = preg_replace('/\D/', '', $data['mobile']);
        if (!preg_match('/^(09|639)\d{9}$/', $mobile)) {
            $errors[] = 'Invalid mobile number format (must be 09XXXXXXXXX or +639XXXXXXXXX)';
        }
    }
    
    // Date validation
    if (!empty($data['dob'])) {
        $dobDate = new DateTime($data['dob']);
        $today = new DateTime();
        if ($dobDate >= $today) {
            $errors[] = 'Date of Birth must be in the past';
        }
    }
    
    // If there are validation errors
    if (!empty($errors)) {
        $error_message = implode('<br>', $errors);
    } else {
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // 1. Insert into applicants table
        $sql_applicant = "INSERT INTO applicants (
            last_name, first_name, middle_name, suffix, dob, sex, civil_status, tin,
            nationality, religion, place_of_birth,
            mobile, email, telephone, printed_name, certification_date
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($conn, $sql_applicant);
        mysqli_stmt_bind_param($stmt, "ssssssssssssssss",
            $data['last_name'], $data['first_name'], $data['middle_name'], $data['suffix'],
            $data['dob'], $data['sex'], $data['civil_status'], $data['tin'],
            $data['nationality'], $data['religion'], $data['place_of_birth'],
            $data['mobile'], $data['email'], $data['telephone'], $data['printed_name'], $data['certification_date']
        );
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception('Error inserting applicant: ' . mysqli_error($conn));
        }
        
        $applicant_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);
        
        // 2. Insert into applicant_addresses table
        $sql_address = "INSERT INTO applicant_addresses (
            applicant_id, address_unit, address_street, address_subdivision, address_barangay,
            address_city, address_province, address_country, address_zip, same_as_place_of_birth
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($conn, $sql_address);
        mysqli_stmt_bind_param($stmt, "issssssssi",
            $applicant_id, $data['address_unit'], $data['address_street'], $data['address_subdivision'],
            $data['address_barangay'], $data['address_city'], $data['address_province'],
            $data['address_country'], $data['address_zip'], $data['same_as_home_address']
        );
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception('Error inserting address: ' . mysqli_error($conn));
        }
        mysqli_stmt_close($stmt);
        
        // 3. Insert into applicant_parents table
        $sql_parents = "INSERT INTO applicant_parents (
            applicant_id, father_last_name, father_first_name, father_middle_name, father_suffix,
            mother_last_name, mother_first_name, mother_middle_name, mother_suffix
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($conn, $sql_parents);
        mysqli_stmt_bind_param($stmt, "issssssss",
            $applicant_id, $data['father_last_name'], $data['father_first_name'], $data['father_middle_name'],
            $data['father_suffix'], $data['mother_last_name'], $data['mother_first_name'],
            $data['mother_middle_name'], $data['mother_suffix']
        );
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception('Error inserting parents info: ' . mysqli_error($conn));
        }
        mysqli_stmt_close($stmt);
        
        // 4. Insert into applicant_spouse table (only if spouse data exists)
        if (!empty($data['spouse_first_name'])) {
            $sql_spouse = "INSERT INTO applicant_spouse (
                applicant_id, spouse_last_name, spouse_first_name, spouse_middle_name, spouse_suffix, spouse_dob
            ) VALUES (?, ?, ?, ?, ?, ?)";
            
            $stmt = mysqli_prepare($conn, $sql_spouse);
            mysqli_stmt_bind_param($stmt, "isssss",
                $applicant_id, $data['spouse_last_name'], $data['spouse_first_name'],
                $data['spouse_middle_name'], $data['spouse_suffix'], $data['spouse_dob']
            );
            
            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception('Error inserting spouse info: ' . mysqli_error($conn));
            }
            mysqli_stmt_close($stmt);
        }
        
        // 5. Insert into applicant_children table (only if child data exists)
        if (!empty($data['child1_first_name'])) {
            $sql_child = "INSERT INTO applicant_children (
                applicant_id, child_last_name, child_first_name, child_middle_name, child_suffix, child_dob, relationship
            ) VALUES (?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = mysqli_prepare($conn, $sql_child);
            mysqli_stmt_bind_param($stmt, "issssss",
                $applicant_id, $data['child1_last_name'], $data['child1_first_name'],
                $data['child1_middle_name'], $data['child1_suffix'], $data['child1_dob'], $data['child1_relationship']
            );
            
            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception('Error inserting child info: ' . mysqli_error($conn));
            }
            mysqli_stmt_close($stmt);
        }
        
        // 6. Insert into applicant_employment table (only if employment data exists)
        if (!empty($data['se_profession']) || !empty($data['ofw_foreign_address']) || !empty($data['nws_spouse_sss'])) {
            $employment_type = '';
            if (!empty($data['se_profession'])) $employment_type = 'Self-Employed';
            elseif (!empty($data['ofw_foreign_address'])) $employment_type = 'OFW';
            elseif (!empty($data['nws_spouse_sss'])) $employment_type = 'Non-Working Spouse';
            
            $sql_employment = "INSERT INTO applicant_employment (
                applicant_id, employment_type,
                se_profession, se_year_started, se_monthly_earnings,
                ofw_foreign_address, ofw_monthly_earnings,
                nws_spouse_sss, nws_spouse_income, flexi_fund
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = mysqli_prepare($conn, $sql_employment);
            mysqli_stmt_bind_param($stmt, "isssdsdsss",
                $applicant_id, $employment_type,
                $data['se_profession'], $data['se_year_started'], $data['se_monthly_earnings'],
                $data['ofw_foreign_address'], $data['ofw_monthly_earnings'],
                $data['nws_spouse_sss'], $data['nws_spouse_income'], $data['flexi_fund']
            );
            
            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception('Error inserting employment info: ' . mysqli_error($conn));
            }
            mysqli_stmt_close($stmt);
        }
        
        // 7. Insert into applicant_certification table
        $sql_cert = "INSERT INTO applicant_certification (applicant_id, additional_sheet) VALUES (?, ?)";
        
        $stmt = mysqli_prepare($conn, $sql_cert);
        mysqli_stmt_bind_param($stmt, "ii", $applicant_id, $data['additional_sheet']);
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception('Error inserting certification info: ' . mysqli_error($conn));
        }
        mysqli_stmt_close($stmt);
        
        // Commit transaction
        mysqli_commit($conn);

        $success_message = 'SSS Personal Record submitted successfully! Data has been saved to the database.';

    } catch (Exception $e) {
        // Rollback transaction on error
        mysqli_rollback($conn);
        $error_message = 'Database error: ' . $e->getMessage();
    }
} else {
    $error_message = 'Invalid request method';
}

// Close database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SSS Form Submission Result</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border: 1px solid #f5c6cb;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            border: none;
            cursor: pointer;
        }
        .button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (isset($success_message)): ?>
            <div class="success">
                <h2>Success!</h2>
                <p><?php echo htmlspecialchars($success_message); ?></p>
            </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="error">
                <h2>Error</h2>
                <p><?php echo $error_message; ?></p>
            </div>
        <?php endif; ?>

        <a href="index.html" class="button">Return to Form</a>
    </div>
</body>
</html>