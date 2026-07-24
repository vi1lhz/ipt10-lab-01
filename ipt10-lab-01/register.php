<?php

session_start();

$errors = $_SESSION['errors'] ?? [];
$formData = $_SESSION['form_data'] ?? [];

// Clear session data so errors don't persist on page refresh
unset($_SESSION['errors'], $_SESSION['form_data']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AUF - Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <!-- Header with AUF Logo -->
    <header class="form-header">
        <img src="AUFLOGO.png" alt="Angeles University Foundation Logo" class="logo">
        <h2>Student Registration Form</h2>
    </header>

    <!-- Error Messages Display -->
    <?php if (!empty($errors)): ?>
        <div class="alert error-alert">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="summary.php" method="POST" novalidate>
        
        <!-- Full Name (Required) -->
        <div class="form-group">
            <label for="name">Full Name <span class="required">*</span></label>
            <input 
                type="text" 
                id="name" 
                name="name" 
                value="<?= htmlspecialchars($formData['name'] ?? '') ?>" 
                required
            >
        </div>

        <!-- Date of Birth -->
        <div class="form-group">
            <label for="dob">Date of Birth</label>
            <input 
                type="date" 
                id="dob" 
                name="dob" 
                value="<?= htmlspecialchars($formData['dob'] ?? '') ?>"
            >
        </div>

        <!-- Sex -->
        <div class="form-group">
            <label>Sex</label>
            <div class="radio-group">
                <label>
                    <input 
                        type="radio" 
                        name="sex" 
                        value="Male" 
                        <?= (isset($formData['sex']) && $formData['sex'] === 'Male') ? 'checked' : '' ?>
                    > Male
                </label>
                <label>
                    <input 
                        type="radio" 
                        name="sex" 
                        value="Female" 
                        <?= (isset($formData['sex']) && $formData['sex'] === 'Female') ? 'checked' : '' ?>
                    > Female
                </label>
            </div>
        </div>

        <!-- Email Address (Required) -->
        <div class="form-group">
            <label for="email">Email Address <span class="required">*</span></label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                value="<?= htmlspecialchars($formData['email'] ?? '') ?>" 
                required
            >
        </div>

        <!-- Address -->
        <div class="form-group">
            <label for="address">Address</label>
            <textarea id="address" name="address" rows="3"><?= htmlspecialchars($formData['address'] ?? '') ?></textarea>
        </div>

        <!-- College Department -->
        <div class="form-group">
            <label for="department">College Department</label>
            <select id="department" name="department">
                <option value="">-- Select Department --</option>
                <?php
                $departments = [
                    "CEA"  => "College of Engineering and Architecture",
                    "CCS"  => "College of Computer Studies",
                    "CBA"  => "College of Business and Accountancy",
                    "CON"  => "College of Nursing",
                    "CED"  => "College of Education",
                    "CAS"  => "College of Arts and Sciences"
                ];
                foreach ($departments as $key => $deptName):
                    $selected = (isset($formData['department']) && $formData['department'] === $key) ? 'selected' : '';
                    echo "<option value=\"$key\" $selected>$deptName ($key)</option>";
                endforeach;
                ?>
            </select>
        </div>

        <!-- Academic Program -->
        <div class="form-group">
            <label for="program">Program</label>
            <input 
                type="text" 
                id="program" 
                name="program" 
                placeholder="e.g. BS Information Technology"
                value="<?= htmlspecialchars($formData['program'] ?? '') ?>"
            >
        </div>

        <!-- Mobile Number -->
        <div class="form-group">
            <label for="mobile">Mobile Number</label>
            <input 
                type="tel" 
                id="mobile" 
                name="mobile" 
                placeholder="09XXXXXXXXX"
                value="<?= htmlspecialchars($formData['mobile'] ?? '') ?>"
            >
        </div>

        <!-- Action Buttons -->
        <div class="form-actions">
            <button type="reset" class="btn btn-reset">Reset</button>
            <button type="submit" class="btn btn-submit">Submit Registration</button>
        </div>

    </form>
</div>

</body>
</html>