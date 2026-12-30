<?php
// Online Student Registration Form - Bhaskar C H (4GH24CS021)
// Displays the registration form. Submission is handled by process.php.
session_start();
$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
function old($key, $old) { return htmlspecialchars($old[$key] ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Online Student Registration</title>
<link rel="stylesheet" href="style.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<header>
  <h1>Online Student Registration</h1>
  <p>Government Engineering College, Hassan &middot; Department of CSE</p>
</header>

<main class="card">
  <?php if (!empty($errors)): ?>
    <div class="alert error">
      <strong>Please correct the following:</strong>
      <ul>
        <?php foreach ($errors as $e): ?>
          <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form id="regForm" action="process.php" method="post" novalidate>
    <fieldset>
      <legend>Personal Information</legend>

      <label for="name">Full Name *</label>
      <input type="text" id="name" name="name" value="<?= old('name', $old) ?>" placeholder="e.g. Bhaskar C H" required>

      <label for="usn">USN *</label>
      <input type="text" id="usn" name="usn" value="<?= old('usn', $old) ?>" placeholder="e.g. 4GH24CS021" required>

      <label for="dob">Date of Birth *</label>
      <input type="date" id="dob" name="dob" value="<?= old('dob', $old) ?>" required>

      <label>Gender *</label>
      <div class="inline">
        <?php foreach (['Male','Female','Other'] as $g): ?>
          <label class="check"><input type="radio" name="gender" value="<?= $g ?>" <?= (($old['gender'] ?? '') === $g) ? 'checked' : '' ?>> <?= $g ?></label>
        <?php endforeach; ?>
      </div>

      <label for="email">Email *</label>
      <input type="email" id="email" name="email" value="<?= old('email', $old) ?>" placeholder="you@example.com" required>

      <label for="mobile">Mobile Number *</label>
      <input type="tel" id="mobile" name="mobile" value="<?= old('mobile', $old) ?>" placeholder="10-digit mobile number" maxlength="10" required>
    </fieldset>

    <fieldset>
      <legend>Course Information</legend>

      <label for="department">Department *</label>
      <select id="department" name="department" required>
        <option value="">-- Select Department --</option>
        <?php foreach (['Computer Science & Engineering','Information Science & Engineering','Electronics & Communication Engineering','Electrical & Electronics Engineering','Mechanical Engineering','Civil Engineering'] as $d): ?>
          <option value="<?= $d ?>" <?= (($old['department'] ?? '') === $d) ? 'selected' : '' ?>><?= $d ?></option>
        <?php endforeach; ?>
      </select>

      <label for="semester">Semester *</label>
      <select id="semester" name="semester" required>
        <option value="">-- Select Semester --</option>
        <?php for ($i = 1; $i <= 8; $i++): ?>
          <option value="<?= $i ?>" <?= (($old['semester'] ?? '') == $i) ? 'selected' : '' ?>><?= $i ?></option>
        <?php endfor; ?>
      </select>

      <label for="year">Academic Year *</label>
      <select id="year" name="year" required>
        <option value="">-- Select Academic Year --</option>
        <?php foreach (['2024-25','2025-26','2026-27','2027-28'] as $y): ?>
          <option value="<?= $y ?>" <?= (($old['year'] ?? '') === $y) ? 'selected' : '' ?>><?= $y ?></option>
        <?php endforeach; ?>
      </select>
    </fieldset>

    <fieldset>
      <legend>Address &amp; Interests</legend>

      <label for="address">Address *</label>
      <textarea id="address" name="address" rows="3" placeholder="Your residential address" required><?= old('address', $old) ?></textarea>

      <label>Skills / Interests</label>
      <div class="inline">
        <?php foreach (['Web Development','Python','Java','C / C++','Data Science','Machine Learning','Cloud Computing','UI / UX Design'] as $s): ?>
          <label class="check"><input type="checkbox" name="skills[]" value="<?= $s ?>" <?= in_array($s, $old['skills'] ?? []) ? 'checked' : '' ?>> <?= $s ?></label>
        <?php endforeach; ?>
      </div>

      <label class="check terms">
        <input type="checkbox" id="terms" name="terms" value="yes" <?= !empty($old['terms']) ? 'checked' : '' ?>>
        I confirm that the information provided is correct. *
      </label>
    </fieldset>

    <div id="formMsg" class="alert" style="display:none"></div>

    <div class="btnrow">
      <button type="submit" class="btn primary">Submit Registration</button>
      <button type="reset" class="btn">Reset</button>
    </div>
  </form>
</main>

<footer>Web Technology Laboratory &middot; Bhaskar C H &middot; 4GH24CS021</footer>
<script src="script.js"></script>
</body>
</html>
