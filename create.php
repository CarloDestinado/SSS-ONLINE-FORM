<?php
session_start();
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create New Record - SSS Personal Record Form</title>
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

    <h1>Create New SSS Personal Record</h1>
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
        <input type="hidden" name="action" value="create">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

        <!-- PERSONAL INFO -->
        <h3>Personal Information</h3>

        <input type="text" name="last_name" placeholder="Last Name" required>
        <input type="text" name="first_name" placeholder="First Name" required>
        <input type="text" name="middle_name" placeholder="Middle Name">
        <input type="text" name="suffix" placeholder="Suffix">

        <input type="date" name="dob" required>

        <label><input type="radio" name="sex" value="Male" required> Male
        <input type="radio" name="sex" value="Female"> Female</label>
        

        <label><input type="radio" name="civil_status" value="Single" required> Single
            <input type="radio" name="civil_status" value="Married"> Married
            <input type="radio" name="civil_status" value="Widowed"> Widowed</label>
            
        <input type="text" name="tin" placeholder="TIN">
        <input type="text" name="nationality" placeholder="Nationality" required>
        <input type="text" name="religion" placeholder="Religion">

        <textarea name="place_of_birth" placeholder="Place of Birth" required></textarea>

        <label>
            <input type="checkbox" id="sameAsHomeAddress" name="same_as_home_address" value="1">
            Same as Home Address
        </label>

        <!-- ADDRESS -->
        <h3>Home Address</h3>

        <input type="text" name="address_unit" placeholder="House / Unit">
        <input type="text" name="address_street" placeholder="Street">
        <input type="text" name="address_subdivision" placeholder="Subdivision">
        <input type="text" name="address_barangay" placeholder="Barangay">

        <div id="homeAddressGroup">
            <input type="text" name="address_city" placeholder="City">
            <input type="text" name="address_province" placeholder="Province">
            <input type="text" name="address_country" value="PHILIPPINES">
            <input type="text" name="address_zip" placeholder="ZIP Code">
        </div>

        <!-- CONTACT -->
        <h3>Contact Information</h3>

        <input type="text" name="mobile" placeholder="Mobile Number" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="telephone" placeholder="Telephone">

        <!-- PARENTS -->
        <h3>Parents Information</h3>

        <input type="text" name="father_last_name" placeholder="Father Last Name">
        <input type="text" name="father_first_name" placeholder="Father First Name">
        <input type="text" name="father_middle_name" placeholder="Father Middle Name">
        <input type="text" name="father_suffix" placeholder="Father Suffix">

        <input type="text" name="mother_last_name" placeholder="Mother Last Name">
        <input type="text" name="mother_first_name" placeholder="Mother First Name">
        <input type="text" name="mother_middle_name" placeholder="Mother Middle Name">
        <input type="text" name="mother_suffix" placeholder="Mother Suffix">

        <!-- SPOUSE -->
        <h3>Spouse</h3>

        <input type="text" name="spouse_last_name" placeholder="Spouse Last Name">
        <input type="text" name="spouse_first_name" placeholder="Spouse First Name">
        <input type="text" name="spouse_middle_name" placeholder="Spouse Middle Name">
        <input type="text" name="spouse_suffix" placeholder="Spouse Suffix">
        <input type="date" name="spouse_dob">

        <!-- CHILD -->
        <h3>Child</h3>

        <input type="text" name="child1_last_name" placeholder="Child Last Name">
        <input type="text" name="child1_first_name" placeholder="Child First Name">
        <input type="text" name="child1_middle_name" placeholder="Child Middle Name">
        <input type="text" name="child1_suffix" placeholder="Child Suffix">
        <input type="date" name="child1_dob">

        <select name="child1_relationship">
            <option value="Child">Child</option>
            <option value="Legitimate Child">Legitimate Child</option>
            <option value="Illegitimate Child">Illegitimate Child</option>
        </select>

        <label>
            <input type="checkbox" name="additional_sheet" value="1">
            Using additional sheet
        </label>

        <!-- EMPLOYMENT -->
        <h3>Employment Information</h3>

        <input type="text" name="se_profession" placeholder="Profession">
        <input type="text" name="se_year_started" placeholder="Year Started">
        <input type="text" name="se_monthly_earnings" placeholder="Monthly Earnings">

        <input type="text" name="ofw_foreign_address" placeholder="OFW Address">
        <input type="text" name="ofw_monthly_earnings" placeholder="OFW Earnings">

        <input type="text" name="nws_spouse_sss" placeholder="Spouse SSS">
        <input type="text" name="nws_spouse_income" placeholder="Spouse Income">

        <label><input type="radio" name="flexi_fund" value="YES"> YES</label>
        <label><input type="radio" name="flexi_fund" value="NO"> NO</label>

        <!-- CERTIFICATION -->
        <h3>Certification</h3>

        <input type="text" name="printed_name" placeholder="Printed Name">
        <input type="date" name="certification_date">

        <!-- ACTIONS -->
        <br><br>
        <div class="certification">
            <button type="button" id="resetBtn">Reset</button>
            <button type="submit">Submit Application</button>
            <a href="dashboard.php" style="padding: 10px 20px; background: #666; color: white; text-decoration: none; border-radius: 4px; display: inline-block;">Cancel</a>
        </div>

    </form>

</div>
</body>
</html>
