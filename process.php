<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = 'Invalid request method.';
    header('Location: index.html');
    exit;
}

// CSRF token validation
if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    $_SESSION['error'] = 'Invalid CSRF token.';
    header('Location: index.html');
    exit;
} 

function clean($conn, $value, $upper = false) {
    $value = trim($value ?? '');
    if ($upper) {
        $value = strtoupper($value);
    }
    return mysqli_real_escape_string($conn, $value);
}

$data = [];

$data['last_name'] = clean($conn, $_POST['last_name'], true);
$data['first_name'] = clean($conn, $_POST['first_name'], true);
$data['middle_name'] = clean($conn, $_POST['middle_name'], true);
$data['suffix'] = clean($conn, $_POST['suffix'], true);
$data['dob'] = clean($conn, $_POST['dob']);
$data['sex'] = clean($conn, $_POST['sex']);
$data['civil_status'] = clean($conn, $_POST['civil_status']);
$data['tin'] = clean($conn, $_POST['tin']);
$data['nationality'] = clean($conn, $_POST['nationality'], true);
$data['religion'] = clean($conn, $_POST['religion'], true);
$data['place_of_birth'] = clean($conn, $_POST['place_of_birth'], true);

$data['address_unit'] = clean($conn, $_POST['address_unit'], true);
$data['address_street'] = clean($conn, $_POST['address_street'], true);
$data['address_subdivision'] = clean($conn, $_POST['address_subdivision'], true);
$data['address_barangay'] = clean($conn, $_POST['address_barangay'], true);
$data['address_city'] = clean($conn, $_POST['address_city'], true);
$data['address_province'] = clean($conn, $_POST['address_province'], true);
$data['address_country'] = clean($conn, $_POST['address_country'], true);
$data['address_zip'] = clean($conn, $_POST['address_zip']);
$data['same_as_home_address'] = isset($_POST['same_as_home_address']) ? 1 : 0;

$data['mobile'] = clean($conn, $_POST['mobile']);
$data['email'] = strtolower(clean($conn, $_POST['email']));
$data['telephone'] = clean($conn, $_POST['telephone']);

$data['father_last_name'] = clean($conn, $_POST['father_last_name'], true);
$data['father_first_name'] = clean($conn, $_POST['father_first_name'], true);
$data['father_middle_name'] = clean($conn, $_POST['father_middle_name'], true);
$data['father_suffix'] = clean($conn, $_POST['father_suffix'], true);

$data['mother_last_name'] = clean($conn, $_POST['mother_last_name'], true);
$data['mother_first_name'] = clean($conn, $_POST['mother_first_name'], true);
$data['mother_middle_name'] = clean($conn, $_POST['mother_middle_name'], true);
$data['mother_suffix'] = clean($conn, $_POST['mother_suffix'], true);

$data['spouse_last_name'] = clean($conn, $_POST['spouse_last_name'], true);
$data['spouse_first_name'] = clean($conn, $_POST['spouse_first_name'], true);
$data['spouse_middle_name'] = clean($conn, $_POST['spouse_middle_name'], true);
$data['spouse_suffix'] = clean($conn, $_POST['spouse_suffix'], true);
$data['spouse_dob'] = clean($conn, $_POST['spouse_dob']);

$data['child1_last_name'] = clean($conn, $_POST['child1_last_name'], true);
$data['child1_first_name'] = clean($conn, $_POST['child1_first_name'], true);
$data['child1_middle_name'] = clean($conn, $_POST['child1_middle_name'], true);
$data['child1_suffix'] = clean($conn, $_POST['child1_suffix'], true);
$data['child1_dob'] = clean($conn, $_POST['child1_dob']);
$data['child1_relationship'] = clean($conn, $_POST['child1_relationship']);

$data['se_profession'] = clean($conn, $_POST['se_profession'], true);
$data['se_year_started'] = clean($conn, $_POST['se_year_started']);
$data['se_monthly_earnings'] = clean($conn, $_POST['se_monthly_earnings']);
$data['ofw_foreign_address'] = clean($conn, $_POST['ofw_foreign_address'], true);
$data['ofw_monthly_earnings'] = clean($conn, $_POST['ofw_monthly_earnings']);
$data['nws_spouse_sss'] = clean($conn, $_POST['nws_spouse_sss']);
$data['nws_spouse_income'] = clean($conn, $_POST['nws_spouse_income']);
$data['flexi_fund'] = clean($conn, $_POST['flexi_fund']);
$data['printed_name'] = clean($conn, $_POST['printed_name'], true);
$data['certification_date'] = clean($conn, $_POST['certification_date']);
$data['additional_sheet'] = isset($_POST['additional_sheet']) ? 1 : 0;

$errors = [];
$required = [
    'last_name','first_name','dob','sex','civil_status',
    'nationality','place_of_birth','address_city',
    'address_province','address_zip','mobile','email'
];

foreach ($required as $field) {
    if (empty($data[$field])) {
        $errors[] = ucfirst(str_replace('_',' ', $field)) . ' is required.';
    }
}

if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email format.';
}

if (!preg_match('/^(09|639)\d{9}$/', preg_replace('/\D/', '', $data['mobile']))) {
    $errors[] = 'Invalid Philippine mobile number.';
}

if (!empty($errors)) {
    $_SESSION['error'] = implode('<br>', array_map('htmlspecialchars', $errors));
    header('Location: index.html');
    exit;
} 

mysqli_begin_transaction($conn);

try {
    $stmt = mysqli_prepare($conn, "
        INSERT INTO applicants 
        (last_name, first_name, middle_name, suffix, dob, sex, civil_status, tin,
         nationality, religion, place_of_birth, mobile, email, telephone,
         printed_name, certification_date)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
    ");
    mysqli_stmt_bind_param($stmt, "ssssssssssssssss",
        $data['last_name'], $data['first_name'], $data['middle_name'], $data['suffix'],
        $data['dob'], $data['sex'], $data['civil_status'], $data['tin'],
        $data['nationality'], $data['religion'], $data['place_of_birth'],
        $data['mobile'], $data['email'], $data['telephone'],
        $data['printed_name'], $data['certification_date']
    );
    mysqli_stmt_execute($stmt);
    $applicant_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    $stmt = mysqli_prepare($conn, "
        INSERT INTO applicant_addresses
        (applicant_id, address_unit, address_street, address_subdivision,
         address_barangay, address_city, address_province,
         address_country, address_zip, same_as_place_of_birth)
        VALUES (?,?,?,?,?,?,?,?,?,?)
    ");
    mysqli_stmt_bind_param($stmt, "issssssssi",
        $applicant_id, $data['address_unit'], $data['address_street'],
        $data['address_subdivision'], $data['address_barangay'],
        $data['address_city'], $data['address_province'],
        $data['address_country'], $data['address_zip'],
        $data['same_as_home_address']
    );
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    mysqli_commit($conn);
    $_SESSION['success'] = 'Form submitted successfully.';

} catch (Exception $e) {
    error_log($e->getMessage());
    mysqli_rollback($conn);
    $_SESSION['error'] = 'An internal error occurred. Please try again later.';
    header('Location: index.html');
    exit;
} 

mysqli_close($conn);
