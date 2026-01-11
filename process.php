<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database configuration
require_once 'config.php';

// Set response header to JSON
header('Content-Type: application/json');

// Initialize response array
$response = ['success' => false, 'message' => ''];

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
    $data['same_as_home_address'] = isset($_POST['same_as_home_address']) ? 1 : 0;
    
    // Home Address
    $data['address_unit'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['address_unit'] ?? '')));
    $data['address_street'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['address_street'] ?? '')));
    $data['address_subdivision'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['address_subdivision'] ?? '')));
    $data['address_barangay'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['address_barangay'] ?? '')));
    $data['address_city'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['address_city'] ?? '')));
    $data['address_province'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['address_province'] ?? '')));
    $data['address_country'] = mysqli_real_escape_string($conn, strtoupper(trim($_POST['address_country'] ?? '')));
    $data['address_zip'] = mysqli_real_escape_string($conn, trim($_POST['address_zip'] ?? ''));
    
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
    
    // If checkbox is checked, ensure place of birth has proper format for address parsing
    if (isset($_POST['same_as_home_address']) && $_POST['same_as_home_address'] == '1') {
        if (!empty($data['place_of_birth'])) {
            // Parse place of birth for address components
            $parts = explode(',', $data['place_of_birth']);
            if (count($parts) < 2) {
                $errors[] = 'When using "Same as Home Address", place of birth must include City and Province separated by commas';
            }
        }
    }
    
    // If there are validation errors
    if (!empty($errors)) {
        $response['message'] = implode('<br>', $errors);
        echo json_encode($response);
        exit;
    }
    
    // Prepare SQL statement
    $sql = "INSERT INTO sss_personal_records (
        last_name, first_name, middle_name, suffix, dob, sex, civil_status, tin,
        nationality, religion, place_of_birth, same_as_home_address,
        address_unit, address_street, address_subdivision, address_barangay,
        address_city, address_province, address_country, address_zip,
        mobile, email, telephone,
        father_last_name, father_first_name, father_middle_name, father_suffix,
        mother_last_name, mother_first_name, mother_middle_name, mother_suffix,
        spouse_last_name, spouse_first_name, spouse_middle_name, spouse_suffix, spouse_dob,
        child1_last_name, child1_first_name, child1_middle_name, child1_suffix, child1_dob, child1_relationship,
        se_profession, se_year_started, se_monthly_earnings,
        ofw_foreign_address, ofw_monthly_earnings,
        nws_spouse_sss, nws_spouse_income, flexi_fund,
        printed_name, certification_date, additional_sheet,
        submission_date
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    
    $stmt = mysqli_prepare($conn, $sql);
    
    if ($stmt) {
        // Bind parameters
        mysqli_stmt_bind_param($stmt, "ssssssssssssssssssssssssssssssssssssssssssssssssssss",
            $data['last_name'], $data['first_name'], $data['middle_name'], $data['suffix'],
            $data['dob'], $data['sex'], $data['civil_status'], $data['tin'],
            $data['nationality'], $data['religion'], $data['place_of_birth'], $data['same_as_home_address'],
            $data['address_unit'], $data['address_street'], $data['address_subdivision'], $data['address_barangay'],
            $data['address_city'], $data['address_province'], $data['address_country'], $data['address_zip'],
            $data['mobile'], $data['email'], $data['telephone'],
            $data['father_last_name'], $data['father_first_name'], $data['father_middle_name'], $data['father_suffix'],
            $data['mother_last_name'], $data['mother_first_name'], $data['mother_middle_name'], $data['mother_suffix'],
            $data['spouse_last_name'], $data['spouse_first_name'], $data['spouse_middle_name'], $data['spouse_suffix'], $data['spouse_dob'],
            $data['child1_last_name'], $data['child1_first_name'], $data['child1_middle_name'], $data['child1_suffix'], $data['child1_dob'], $data['child1_relationship'],
            $data['se_profession'], $data['se_year_started'], $data['se_monthly_earnings'],
            $data['ofw_foreign_address'], $data['ofw_monthly_earnings'],
            $data['nws_spouse_sss'], $data['nws_spouse_income'], $data['flexi_fund'],
            $data['printed_name'], $data['certification_date'], $data['additional_sheet']
        );
        
        // Execute statement
        if (mysqli_stmt_execute($stmt)) {
            $response['success'] = true;
            $response['message'] = 'SSS Personal Record submitted successfully! Data has been saved to the database.';
        } else {
            $response['message'] = 'Database error: ' . mysqli_error($conn);
        }
        
        // Close statement
        mysqli_stmt_close($stmt);
    } else {
        $response['message'] = 'Database preparation error: ' . mysqli_error($conn);
    }
} else {
    $response['message'] = 'Invalid request method';
}

// Close database connection
mysqli_close($conn);

// Return JSON response
echo json_encode($response);
?>