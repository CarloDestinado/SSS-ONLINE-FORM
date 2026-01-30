<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = 'Invalid request method.';
    header('Location: dashboard.php');
    exit;
}

if (!isset($_POST['action'])) {
    $_SESSION['error'] = 'Action not specified.';
    header('Location: dashboard.php');
    exit;
}

// CSRF token validation
if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    $_SESSION['error'] = 'Invalid CSRF token.';
    header('Location: dashboard.php');
    exit;
}

$action = $_POST['action'];

// Sanitize function
function clean($conn, $value, $upper = false) {
    $value = trim($value ?? '');
    if ($upper) {
        $value = strtoupper($value);
    }
    return mysqli_real_escape_string($conn, $value);
}

// ==================== CREATE ====================
if ($action == 'create') {
    try {
        // Collect applicant data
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
        $data['mobile'] = clean($conn, $_POST['mobile']);
        $data['email'] = strtolower(clean($conn, $_POST['email']));
        $data['telephone'] = clean($conn, $_POST['telephone']);
        $data['printed_name'] = clean($conn, $_POST['printed_name']);
        $data['certification_date'] = clean($conn, $_POST['certification_date']);

        // Insert into applicants table
        $insert_query = "INSERT INTO applicants (
            last_name, first_name, middle_name, suffix, dob, sex, civil_status,
            tin, nationality, religion, place_of_birth, mobile, email, telephone,
            printed_name, certification_date
        ) VALUES (
            '{$data['last_name']}', '{$data['first_name']}', '{$data['middle_name']}', '{$data['suffix']}',
            '{$data['dob']}', '{$data['sex']}', '{$data['civil_status']}',
            '{$data['tin']}', '{$data['nationality']}', '{$data['religion']}', '{$data['place_of_birth']}',
            '{$data['mobile']}', '{$data['email']}', '{$data['telephone']}',
            '{$data['printed_name']}', '{$data['certification_date']}'
        )";

        if (!mysqli_query($conn, $insert_query)) {
            throw new Exception(mysqli_error($conn));
        }

        $applicant_id = mysqli_insert_id($conn);

        // Insert address
        $address_data = [];
        $address_data['address_unit'] = clean($conn, $_POST['address_unit'], true);
        $address_data['address_street'] = clean($conn, $_POST['address_street'], true);
        $address_data['address_subdivision'] = clean($conn, $_POST['address_subdivision'], true);
        $address_data['address_barangay'] = clean($conn, $_POST['address_barangay'], true);
        $address_data['address_city'] = clean($conn, $_POST['address_city'], true);
        $address_data['address_province'] = clean($conn, $_POST['address_province'], true);
        $address_data['address_country'] = clean($conn, $_POST['address_country'], true);
        $address_data['address_zip'] = clean($conn, $_POST['address_zip']);
        $address_data['same_as_place_of_birth'] = isset($_POST['same_as_home_address']) ? 1 : 0;

        $address_query = "INSERT INTO applicant_addresses (
            applicant_id, address_unit, address_street, address_subdivision,
            address_barangay, address_city, address_province, address_country, address_zip,
            same_as_place_of_birth
        ) VALUES (
            $applicant_id, '{$address_data['address_unit']}', '{$address_data['address_street']}',
            '{$address_data['address_subdivision']}', '{$address_data['address_barangay']}',
            '{$address_data['address_city']}', '{$address_data['address_province']}',
            '{$address_data['address_country']}', '{$address_data['address_zip']}',
            {$address_data['same_as_place_of_birth']}
        )";

        mysqli_query($conn, $address_query);

        // Insert parents
        $parent_data = [];
        $parent_data['father_last_name'] = clean($conn, $_POST['father_last_name'], true);
        $parent_data['father_first_name'] = clean($conn, $_POST['father_first_name'], true);
        $parent_data['father_middle_name'] = clean($conn, $_POST['father_middle_name'], true);
        $parent_data['father_suffix'] = clean($conn, $_POST['father_suffix'], true);
        $parent_data['mother_last_name'] = clean($conn, $_POST['mother_last_name'], true);
        $parent_data['mother_first_name'] = clean($conn, $_POST['mother_first_name'], true);
        $parent_data['mother_middle_name'] = clean($conn, $_POST['mother_middle_name'], true);
        $parent_data['mother_suffix'] = clean($conn, $_POST['mother_suffix'], true);

        $parent_query = "INSERT INTO applicant_parents (
            applicant_id, father_last_name, father_first_name, father_middle_name, father_suffix,
            mother_last_name, mother_first_name, mother_middle_name, mother_suffix
        ) VALUES (
            $applicant_id, '{$parent_data['father_last_name']}', '{$parent_data['father_first_name']}',
            '{$parent_data['father_middle_name']}', '{$parent_data['father_suffix']}',
            '{$parent_data['mother_last_name']}', '{$parent_data['mother_first_name']}',
            '{$parent_data['mother_middle_name']}', '{$parent_data['mother_suffix']}'
        )";

        mysqli_query($conn, $parent_query);

        // Insert spouse
        if (!empty($_POST['spouse_first_name']) || !empty($_POST['spouse_last_name'])) {
            $spouse_data = [];
            $spouse_data['spouse_last_name'] = clean($conn, $_POST['spouse_last_name'], true);
            $spouse_data['spouse_first_name'] = clean($conn, $_POST['spouse_first_name'], true);
            $spouse_data['spouse_middle_name'] = clean($conn, $_POST['spouse_middle_name'], true);
            $spouse_data['spouse_suffix'] = clean($conn, $_POST['spouse_suffix'], true);
            $spouse_data['spouse_dob'] = clean($conn, $_POST['spouse_dob']);

            $spouse_query = "INSERT INTO applicant_spouse (
                applicant_id, spouse_last_name, spouse_first_name, spouse_middle_name,
                spouse_suffix, spouse_dob
            ) VALUES (
                $applicant_id, '{$spouse_data['spouse_last_name']}', '{$spouse_data['spouse_first_name']}',
                '{$spouse_data['spouse_middle_name']}', '{$spouse_data['spouse_suffix']}',
                '{$spouse_data['spouse_dob']}'
            )";

            mysqli_query($conn, $spouse_query);
        }

        $_SESSION['success'] = 'Record created successfully!';
        header('Location: view_detail.php?id=' . $applicant_id);
        exit;

    } catch (Exception $e) {
        error_log($e->getMessage());
        $_SESSION['error'] = 'An internal error occurred. Please try again later.';
        header('Location: create.php');
        exit;
    }
}

// ==================== UPDATE ====================
elseif ($action == 'update') {
    try {
        if (!isset($_POST['applicant_id'])) {
            throw new Exception('Applicant ID not specified');
        }

        $applicant_id = (int)$_POST['applicant_id'];

        // Collect applicant data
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
        $data['mobile'] = clean($conn, $_POST['mobile']);
        $data['email'] = strtolower(clean($conn, $_POST['email']));
        $data['telephone'] = clean($conn, $_POST['telephone']);
        $data['printed_name'] = clean($conn, $_POST['printed_name']);
        $data['certification_date'] = clean($conn, $_POST['certification_date']);

        // Update applicants table
        $update_query = "UPDATE applicants SET
            last_name = '{$data['last_name']}',
            first_name = '{$data['first_name']}',
            middle_name = '{$data['middle_name']}',
            suffix = '{$data['suffix']}',
            dob = '{$data['dob']}',
            sex = '{$data['sex']}',
            civil_status = '{$data['civil_status']}',
            tin = '{$data['tin']}',
            nationality = '{$data['nationality']}',
            religion = '{$data['religion']}',
            place_of_birth = '{$data['place_of_birth']}',
            mobile = '{$data['mobile']}',
            email = '{$data['email']}',
            telephone = '{$data['telephone']}',
            printed_name = '{$data['printed_name']}',
            certification_date = '{$data['certification_date']}'
        WHERE applicant_id = $applicant_id";

        if (!mysqli_query($conn, $update_query)) {
            throw new Exception(mysqli_error($conn));
        }

        // Update address
        $address_data = [];
        $address_data['address_unit'] = clean($conn, $_POST['address_unit'], true);
        $address_data['address_street'] = clean($conn, $_POST['address_street'], true);
        $address_data['address_subdivision'] = clean($conn, $_POST['address_subdivision'], true);
        $address_data['address_barangay'] = clean($conn, $_POST['address_barangay'], true);
        $address_data['address_city'] = clean($conn, $_POST['address_city'], true);
        $address_data['address_province'] = clean($conn, $_POST['address_province'], true);
        $address_data['address_country'] = clean($conn, $_POST['address_country'], true);
        $address_data['address_zip'] = clean($conn, $_POST['address_zip']);
        $address_data['same_as_place_of_birth'] = isset($_POST['same_as_home_address']) ? 1 : 0;

        $address_query = "UPDATE applicant_addresses SET
            address_unit = '{$address_data['address_unit']}',
            address_street = '{$address_data['address_street']}',
            address_subdivision = '{$address_data['address_subdivision']}',
            address_barangay = '{$address_data['address_barangay']}',
            address_city = '{$address_data['address_city']}',
            address_province = '{$address_data['address_province']}',
            address_country = '{$address_data['address_country']}',
            address_zip = '{$address_data['address_zip']}',
            same_as_place_of_birth = {$address_data['same_as_place_of_birth']}
        WHERE applicant_id = $applicant_id";

        mysqli_query($conn, $address_query);

        // Update parents
        $parent_data = [];
        $parent_data['father_last_name'] = clean($conn, $_POST['father_last_name'], true);
        $parent_data['father_first_name'] = clean($conn, $_POST['father_first_name'], true);
        $parent_data['father_middle_name'] = clean($conn, $_POST['father_middle_name'], true);
        $parent_data['father_suffix'] = clean($conn, $_POST['father_suffix'], true);
        $parent_data['mother_last_name'] = clean($conn, $_POST['mother_last_name'], true);
        $parent_data['mother_first_name'] = clean($conn, $_POST['mother_first_name'], true);
        $parent_data['mother_middle_name'] = clean($conn, $_POST['mother_middle_name'], true);
        $parent_data['mother_suffix'] = clean($conn, $_POST['mother_suffix'], true);

        $parent_query = "UPDATE applicant_parents SET
            father_last_name = '{$parent_data['father_last_name']}',
            father_first_name = '{$parent_data['father_first_name']}',
            father_middle_name = '{$parent_data['father_middle_name']}',
            father_suffix = '{$parent_data['father_suffix']}',
            mother_last_name = '{$parent_data['mother_last_name']}',
            mother_first_name = '{$parent_data['mother_first_name']}',
            mother_middle_name = '{$parent_data['mother_middle_name']}',
            mother_suffix = '{$parent_data['mother_suffix']}'
        WHERE applicant_id = $applicant_id";

        mysqli_query($conn, $parent_query);

        $_SESSION['success'] = 'Record updated successfully!';
        header('Location: view_detail.php?id=' . $applicant_id);
        exit;

    } catch (Exception $e) {
        error_log($e->getMessage());
        $_SESSION['error'] = 'An internal error occurred. Please try again later.';
        header('Location: update.php?id=' . ($_POST['applicant_id'] ?? ''));
        exit;
    }
}

// ==================== DELETE ====================
elseif ($action == 'delete') {
    try {
        if (!isset($_POST['applicant_id'])) {
            throw new Exception('Applicant ID not specified');
        }

        $applicant_id = (int)$_POST['applicant_id'];

        // Delete associated records first (foreign key constraints)
        mysqli_query($conn, "DELETE FROM applicant_addresses WHERE applicant_id = $applicant_id");
        mysqli_query($conn, "DELETE FROM applicant_parents WHERE applicant_id = $applicant_id");
        mysqli_query($conn, "DELETE FROM applicant_spouse WHERE applicant_id = $applicant_id");
        mysqli_query($conn, "DELETE FROM applicant_children WHERE applicant_id = $applicant_id");
        mysqli_query($conn, "DELETE FROM applicant_employment WHERE applicant_id = $applicant_id");

        // Delete applicant
        $delete_query = "DELETE FROM applicants WHERE applicant_id = $applicant_id";

        if (!mysqli_query($conn, $delete_query)) {
            throw new Exception(mysqli_error($conn));
        }

        $_SESSION['success'] = 'Record deleted successfully!';
        header('Location: read.php');
        exit;

    } catch (Exception $e) {
        error_log($e->getMessage());
        $_SESSION['error'] = 'An internal error occurred. Please try again later.';
        header('Location: read.php');
        exit;
    }
}

else {
    $_SESSION['error'] = 'Unknown action.';
    header('Location: dashboard.php');
    exit;
}
?>
