<?php
/**
 * Angeles University Foundation - Registration Summary
 * 
 * Process form data sent via POST. If required fields ('name' and 'email') 
 * are missing or invalid, redirect back to register.php.
 */

session_start();

// Direct access prevention: Redirect to registration form if not submitted via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.php");
    exit();
}

// --------------------------------------------------
// 1. Sanitize & Collect Form Inputs
// --------------------------------------------------
$name       = trim($_POST['name'] ?? '');
$dob        = trim($_POST['dob'] ?? '');
$sex        = trim($_POST['sex'] ?? '');
$email      = trim($_POST['email'] ?? '');
$address    = trim($_POST['address'] ?? '');
$department = trim($_POST['department'] ?? '');
$program    = trim($_POST['program'] ?? '');
$mobile     = trim($_POST['mobile'] ?? '');

// --------------------------------------------------
// 2. Server-side Validation
// --------------------------------------------------
$errors = [];

// Name validation (Required)
if (empty($name)) {
    $errors[] = "Full Name is required.";
}

// Email validation (Required & valid format)
if (empty($email)) {
    $errors[] = "Email Address is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please provide a valid email address.";
}

// --------------------------------------------------
// 3. Handle Validation Failure
// --------------------------------------------------
if (!empty($errors)) {
    // Store errors and user inputs in session to re-populate the form
    $_SESSION['errors'] = $errors;
    $_SESSION['form_data'] = $_POST;

    // Redirect back to registration page
    header("Location: register.php");
    exit();
}

// --------------------------------------------------
// 4. Dynamic Styling Logic for Name Field
// --------------------------------------------------
$nameBgClass = '';
if ($sex === 'Male') {
    $nameBgClass = 'bg-male';   // Blue background
} elseif ($sex === 'Female') {
    $nameBgClass = 'bg-female'; // Red background
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AUF - Registration Summary</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <header class="form-header">
        <img src="AUFLOGO.png" alt="Angeles University Foundation Logo" class="logo">
        <h2>Registration Summary</h2>
    </header>

    <p class="summary-subtitle">Please review your submitted information below:</p>

    <!-- Data Summary Table -->
    <table class="summary-table">
        <tbody>
            <tr>
                <th>Full Name</th>
                <!-- The class varies based on selected sex (Male=Blue, Female=Red) -->
                <td class="<?= $nameBgClass ?>">
                    <strong><?= htmlspecialchars($name) ?></strong>
                </td>
            </tr>
            <tr>
                <th>Date of Birth</th>
                <td><?= !empty($dob) ? htmlspecialchars($dob) : '<em>Not specified</em>' ?></td>
            </tr>
            <tr>
                <th>Sex</th>
                <td><?= !empty($sex) ? htmlspecialchars($sex) : '<em>Not specified</em>' ?></td>
            </tr>
            <tr>
                <th>Email Address</th>
                <td><?= htmlspecialchars($email) ?></td>
            </tr>
            <tr>
                <th>Address</th>
                <td><?= !empty($address) ? nl2br(htmlspecialchars($address)) : '<em>Not specified</em>' ?></td>
            </tr>
            <tr>
                <th>College Department</th>
                <td><?= !empty($department) ? htmlspecialchars($department) : '<em>Not specified</em>' ?></td>
            </tr>
            <tr>
                <th>Program</th>
                <td><?= !empty($program) ? htmlspecialchars($program) : '<em>Not specified</em>' ?></td>
            </tr>
            <tr>
                <th>Mobile Number</th>
                <td><?= !empty($mobile) ? htmlspecialchars($mobile) : '<em>Not specified</em>' ?></td>
            </tr>
        </tbody>
    </table>

    <div class="form-actions">
        <a href="register.php" class="btn btn-submit">Submit Another Response</a>
    </div>
</div>

</body>
</html>