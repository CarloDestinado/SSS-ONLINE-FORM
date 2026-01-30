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
    <title>Update Record - SSS Personal Record Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('sssForm');
        const sameAsHome = document.getElementById('sameAsHomeAddress');
        const homeAddressGroup = document.getElementById('homeAddressGroup');
        const resetBtn = document.getElementById('resetBtn');

        // Toggle address
        sameAsHome.addEventListener('change', function () {
            if (this.checked) {
                homeAddressGroup.style.opacity = '0.5';
                homeAddressGroup.style.pointerEvents = 'none';
            } else {
                homeAddressGroup.style.opacity = '1';
                homeAddressGroup.style.pointerEvents = 'auto';
            }
        });

        // Uppercase text before submit
        form.addEventListener('submit', function () {
            form.querySelectorAll('input[type="text"], textarea').forEach(el => {
                el.value = el.value.toUpperCase();
            });
        });

        // Reset
        resetBtn.addEventListener('click', function () {
            if (confirm('Reset form?')) {
                form.reset();
                homeAddressGroup.style.opacity = '1';
                homeAddressGroup.style.pointerEvents = 'auto';
            }
        });
    });
    </script>
</head>

<body>
<?php include 'navigation.php'; ?>

<div class="container">

    <h1>Update SSS Personal Record</h1>
    <p>Social Security System | Republic of the Philippines</p>

    <?php
    if (isset($_SESSION['error']) && !empty($_SESSION['error'])) {
        echo '<div style="color: red; background-color: #ffe6e6; padding: 10px; margin: 10px 0; border: 1px solid #ff9999; border-radius: 4px;">';
        echo $_SESSION['error'];
        echo '</div>';
        unset($_SESSION['error']);
    }
    
    if (isset($_SESSION['success']) && !empty($_SESSION['success'])) {
        echo '<div style="color: green; background-color: #e6ffe6; padding: 10px; margin: 10px 0; border: 1px solid #99ff99; border-radius: 4px;">';
        echo $_SESSION['success'];
        echo '</div>';
        unset($_SESSION['success']);
    }
    ?>

    <!-- FORM -->
    <form id="sssForm" action="process_crud.php" method="POST">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="applicant_id" value="<?php echo $id; ?>">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

        <!-- PERSONAL INFO -->
        <h3>Personal Information</h3>

        <input type="text" name="last_name" placeholder="Last Name" value="<?php echo htmlspecialchars($data['last_name']); ?>" required>
        <input type="text" name="first_name" placeholder="First Name" value="<?php echo htmlspecialchars($data['first_name']); ?>" required>
        <input type="text" name="middle_name" placeholder="Middle Name" value="<?php echo htmlspecialchars($data['middle_name'] ?? ''); ?>">
        <input type="text" name="suffix" placeholder="Suffix" value="<?php echo htmlspecialchars($data['suffix'] ?? ''); ?>">

        <input type="date" name="dob" value="<?php echo $data['dob']; ?>" required>

        <label>
            <input type="radio" name="sex" value="Male" <?php echo $data['sex'] == 'Male' ? 'checked' : ''; ?> required> Male
            <input type="radio" name="sex" value="Female" <?php echo $data['sex'] == 'Female' ? 'checked' : ''; ?>> Female
        </label>
        

        <label>
            <input type="radio" name="civil_status" value="Single" <?php echo $data['civil_status'] == 'Single' ? 'checked' : ''; ?> required> Single
            <input type="radio" name="civil_status" value="Married" <?php echo $data['civil_status'] == 'Married' ? 'checked' : ''; ?>> Married
            <input type="radio" name="civil_status" value="Widowed" <?php echo $data['civil_status'] == 'Widowed' ? 'checked' : ''; ?>> Widowed
        </label>
            
        <input type="text" name="tin" placeholder="TIN" value="<?php echo htmlspecialchars($data['tin'] ?? ''); ?>">
        <input type="text" name="nationality" placeholder="Nationality" value="<?php echo htmlspecialchars($data['nationality']); ?>" required>
        <input type="text" name="religion" placeholder="Religion" value="<?php echo htmlspecialchars($data['religion'] ?? ''); ?>">

        <textarea name="place_of_birth" placeholder="Place of Birth" required><?php echo htmlspecialchars($data['place_of_birth']); ?></textarea>

        <label>
            <input type="checkbox" id="sameAsHomeAddress" name="same_as_home_address" value="1" <?php echo $data['same_as_place_of_birth'] ? 'checked' : ''; ?>>
            Same as Home Address
        </label>

        <!-- ADDRESS -->
        <h3>Home Address</h3>

        <input type="text" name="address_unit" placeholder="House / Unit" value="<?php echo htmlspecialchars($data['address_unit'] ?? ''); ?>">
        <input type="text" name="address_street" placeholder="Street" value="<?php echo htmlspecialchars($data['address_street'] ?? ''); ?>">
        <input type="text" name="address_subdivision" placeholder="Subdivision" value="<?php echo htmlspecialchars($data['address_subdivision'] ?? ''); ?>">
        <input type="text" name="address_barangay" placeholder="Barangay" value="<?php echo htmlspecialchars($data['address_barangay'] ?? ''); ?>">

        <div id="homeAddressGroup">
            <input type="text" name="address_city" placeholder="City" value="<?php echo htmlspecialchars($data['address_city'] ?? ''); ?>">
            <input type="text" name="address_province" placeholder="Province" value="<?php echo htmlspecialchars($data['address_province'] ?? ''); ?>">
            <input type="text" name="address_country" value="<?php echo htmlspecialchars($data['address_country'] ?? 'PHILIPPINES'); ?>">
            <input type="text" name="address_zip" placeholder="ZIP Code" value="<?php echo htmlspecialchars($data['address_zip'] ?? ''); ?>">
        </div>

        <!-- CONTACT -->
        <h3>Contact Information</h3>

        <input type="text" name="mobile" placeholder="Mobile Number" value="<?php echo htmlspecialchars($data['mobile']); ?>" required>
        <input type="email" name="email" placeholder="Email Address" value="<?php echo htmlspecialchars($data['email']); ?>" required>
        <input type="text" name="telephone" placeholder="Telephone" value="<?php echo htmlspecialchars($data['telephone'] ?? ''); ?>">

        <!-- PARENTS -->
        <h3>Parents Information</h3>

        <input type="text" name="father_last_name" placeholder="Father Last Name" value="<?php echo htmlspecialchars($data['father_last_name'] ?? ''); ?>">
        <input type="text" name="father_first_name" placeholder="Father First Name" value="<?php echo htmlspecialchars($data['father_first_name'] ?? ''); ?>">
        <input type="text" name="father_middle_name" placeholder="Father Middle Name" value="<?php echo htmlspecialchars($data['father_middle_name'] ?? ''); ?>">
        <input type="text" name="father_suffix" placeholder="Father Suffix" value="<?php echo htmlspecialchars($data['father_suffix'] ?? ''); ?>">

        <input type="text" name="mother_last_name" placeholder="Mother Last Name" value="<?php echo htmlspecialchars($data['mother_last_name'] ?? ''); ?>">
        <input type="text" name="mother_first_name" placeholder="Mother First Name" value="<?php echo htmlspecialchars($data['mother_first_name'] ?? ''); ?>">
        <input type="text" name="mother_middle_name" placeholder="Mother Middle Name" value="<?php echo htmlspecialchars($data['mother_middle_name'] ?? ''); ?>">
        <input type="text" name="mother_suffix" placeholder="Mother Suffix" value="<?php echo htmlspecialchars($data['mother_suffix'] ?? ''); ?>">

        <!-- SPOUSE -->
        <h3>Spouse</h3>

        <input type="text" name="spouse_last_name" placeholder="Spouse Last Name" value="<?php echo htmlspecialchars($data['spouse_last_name'] ?? ''); ?>">
        <input type="text" name="spouse_first_name" placeholder="Spouse First Name" value="<?php echo htmlspecialchars($data['spouse_first_name'] ?? ''); ?>">
        <input type="text" name="spouse_middle_name" placeholder="Spouse Middle Name" value="<?php echo htmlspecialchars($data['spouse_middle_name'] ?? ''); ?>">
        <input type="text" name="spouse_suffix" placeholder="Spouse Suffix" value="<?php echo htmlspecialchars($data['spouse_suffix'] ?? ''); ?>">
        <input type="date" name="spouse_dob" value="<?php echo $data['spouse_dob'] ?? ''; ?>">

        <!-- CHILD -->
        <h3>Child</h3>

        <input type="text" name="child1_last_name" placeholder="Child Last Name" value="<?php echo htmlspecialchars($data['child1_last_name'] ?? ''); ?>">
        <input type="text" name="child1_first_name" placeholder="Child First Name" value="<?php echo htmlspecialchars($data['child1_first_name'] ?? ''); ?>">
        <input type="text" name="child1_middle_name" placeholder="Child Middle Name" value="<?php echo htmlspecialchars($data['child1_middle_name'] ?? ''); ?>">
        <input type="text" name="child1_suffix" placeholder="Child Suffix" value="<?php echo htmlspecialchars($data['child1_suffix'] ?? ''); ?>">
        <input type="date" name="child1_dob" value="<?php echo $data['child1_dob'] ?? ''; ?>">

        <select name="child1_relationship">
            <option value="Child" <?php echo ($data['child1_relationship'] ?? '') == 'Child' ? 'selected' : ''; ?>>Child</option>
            <option value="Legitimate Child" <?php echo ($data['child1_relationship'] ?? '') == 'Legitimate Child' ? 'selected' : ''; ?>>Legitimate Child</option>
            <option value="Illegitimate Child" <?php echo ($data['child1_relationship'] ?? '') == 'Illegitimate Child' ? 'selected' : ''; ?>>Illegitimate Child</option>
        </select>

        <label>
            <input type="checkbox" name="additional_sheet" value="1">
            Using additional sheet
        </label>

        <!-- EMPLOYMENT -->
        <h3>Employment Information</h3>

        <input type="text" name="se_profession" placeholder="Profession" value="<?php echo htmlspecialchars($data['se_profession'] ?? ''); ?>">
        <input type="text" name="se_year_started" placeholder="Year Started" value="<?php echo htmlspecialchars($data['se_year_started'] ?? ''); ?>">
        <input type="text" name="se_monthly_earnings" placeholder="Monthly Earnings" value="<?php echo htmlspecialchars($data['se_monthly_earnings'] ?? ''); ?>">

        <input type="text" name="ofw_foreign_address" placeholder="OFW Address" value="<?php echo htmlspecialchars($data['ofw_foreign_address'] ?? ''); ?>">
        <input type="text" name="ofw_monthly_earnings" placeholder="OFW Earnings" value="<?php echo htmlspecialchars($data['ofw_monthly_earnings'] ?? ''); ?>">

        <input type="text" name="nws_spouse_sss" placeholder="Spouse SSS" value="<?php echo htmlspecialchars($data['nws_spouse_sss'] ?? ''); ?>">
        <input type="text" name="nws_spouse_income" placeholder="Spouse Income" value="<?php echo htmlspecialchars($data['nws_spouse_income'] ?? ''); ?>">

        <label>
            <input type="radio" name="flexi_fund" value="YES" <?php echo ($data['flexi_fund'] ?? '') == 'YES' ? 'checked' : ''; ?>> YES
            <input type="radio" name="flexi_fund" value="NO" <?php echo ($data['flexi_fund'] ?? '') == 'NO' ? 'checked' : ''; ?>> NO
        </label>

        <!-- CERTIFICATION -->
        <h3>Certification</h3>

        <input type="text" name="printed_name" placeholder="Printed Name" value="<?php echo htmlspecialchars($data['printed_name'] ?? ''); ?>">
        <input type="date" name="certification_date" value="<?php echo $data['certification_date'] ?? ''; ?>">

        <!-- ACTIONS -->
        <br><br>
        <div class="certification">
            <button type="button" id="resetBtn">Reset</button>
            <button type="submit">Update Application</button>
            <a href="read.php" style="padding: 10px 20px; background: #666; color: white; text-decoration: none; border-radius: 4px; display: inline-block;">Cancel</a>
        </div>

    </form>

</div>
</body>
</html>
