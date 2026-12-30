<?php
// Processes the registration form: server-side validation with PHP,
// then displays the submitted information with formatting on success.
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

function clean($v) { return trim(is_array($v) ? '' : (string)$v); }
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$data = [
    'name'       => clean($_POST['name'] ?? ''),
    'usn'        => strtoupper(clean($_POST['usn'] ?? '')),
    'dob'        => clean($_POST['dob'] ?? ''),
    'gender'     => clean($_POST['gender'] ?? ''),
    'email'      => clean($_POST['email'] ?? ''),
    'mobile'     => clean($_POST['mobile'] ?? ''),
    'department' => clean($_POST['department'] ?? ''),
    'semester'   => clean($_POST['semester'] ?? ''),
    'year'       => clean($_POST['year'] ?? ''),
    'address'    => clean($_POST['address'] ?? ''),
    'skills'     => array_map('clean', $_POST['skills'] ?? []),
    'terms'      => clean($_POST['terms'] ?? ''),
];

$errors = [];
if ($data['name'] === '')                                   $errors[] = 'Full name is required.';
if (!preg_match('/^[0-9][A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{3}$/', $data['usn']))
                                                             $errors[] = 'Enter a valid USN (e.g. 4GH24CS021).';
$dob = DateTime::createFromFormat('Y-m-d', $data['dob']);
if (!$dob || $dob > new DateTime())                          $errors[] = 'Enter a valid date of birth.';
if (!in_array($data['gender'], ['Male','Female','Other']))  $errors[] = 'Select your gender.';
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL))     $errors[] = 'Enter a valid email address.';
if (!preg_match('/^[6-9][0-9]{9}$/', $data['mobile']))     $errors[] = 'Enter a valid 10-digit Indian mobile number.';
if ($data['department'] === '')                             $errors[] = 'Select your department.';
if (!in_array($data['semester'], ['1','2','3','4','5','6','7','8']))
                                                             $errors[] = 'Select your semester.';
if ($data['year'] === '')                                   $errors[] = 'Select the academic year.';
if ($data['address'] === '')                                $errors[] = 'Address is required.';
if ($data['terms'] !== 'yes')                               $errors[] = 'Please confirm that the information is correct.';

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data;
    header('Location: index.php');
    exit;
}

$regId = 'REG-' . date('Y') . '-' . strtoupper(substr(md5($data['usn'] . time()), 0, 6));
$dobFormatted = $dob->format('d F Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration Successful</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>Registration Successful</h1>
  <p>Government Engineering College, Hassan &middot; Department of CSE</p>
</header>

<main class="card">
  <div class="alert success">
    Thank you, <strong><?= e($data['name']) ?></strong>! Your registration has been
    submitted successfully. Your Registration ID is <strong><?= e($regId) ?></strong>.
  </div>

  <h2>Submitted Information</h2>
  <table class="summary">
    <tr><th>Registration ID</th><td><?= e($regId) ?></td></tr>
    <tr><th>Full Name</th><td><?= e($data['name']) ?></td></tr>
    <tr><th>USN</th><td><?= e($data['usn']) ?></td></tr>
    <tr><th>Date of Birth</th><td><?= e($dobFormatted) ?></td></tr>
    <tr><th>Gender</th><td><?= e($data['gender']) ?></td></tr>
    <tr><th>Email</th><td><?= e($data['email']) ?></td></tr>
    <tr><th>Mobile Number</th><td>+91 <?= e($data['mobile']) ?></td></tr>
    <tr><th>Department</th><td><?= e($data['department']) ?></td></tr>
    <tr><th>Semester</th><td><?= e($data['semester']) ?></td></tr>
    <tr><th>Academic Year</th><td><?= e($data['year']) ?></td></tr>
    <tr><th>Address</th><td><?= nl2br(e($data['address'])) ?></td></tr>
    <tr><th>Skills / Interests</th><td><?= e($data['skills'] ? implode(', ', $data['skills']) : 'None selected') ?></td></tr>
    <tr><th>Submitted On</th><td><?= date('d F Y, h:i A') ?></td></tr>
  </table>

  <div class="btnrow noprint">
    <button class="btn primary" onclick="window.print()">Print / Save as PDF</button>
    <a class="btn" href="index.php">New Registration</a>
  </div>
</main>

<footer>Web Technology Laboratory &middot; Bhaskar C H &middot; 4GH24CS021</footer>
</body>
</html>
