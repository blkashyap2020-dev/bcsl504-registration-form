<?php
date_default_timezone_set('Asia/Kolkata');

function clean(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

// Guard against direct GET access
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <title>No Submission Found | BCSL504 Assignment 2</title>
      <link rel="stylesheet" href="css/style.css" />
    </head>
    <body>
      <div class="page-wrap">
        <main class="card card-standalone" style="text-align: center; padding: 48px 28px;">
          <h1 style="margin-bottom: 10px;">No Application Data Submitted</h1>
          <p style="color: #475569; margin-bottom: 24px;">
            Please fill out the registration form first so your submitted details can be displayed here.
          </p>
          <a href="index.html" class="btn btn-primary">← Go to Registration Form</a>
        </main>
      </div>
    </body>
    </html>
    <?php
    exit;
}

// Read & sanitize submitted fields
$fullName    = clean($_POST['full_name'] ?? '');
$usn         = strtoupper(clean($_POST['usn'] ?? ''));
$email       = clean($_POST['email'] ?? '');
$phone       = clean($_POST['phone'] ?? '');
$dobRaw      = trim($_POST['dob'] ?? '');
$gender      = clean($_POST['gender'] ?? '');
$branch      = clean($_POST['branch'] ?? '');
$semester    = clean($_POST['semester'] ?? '');
$track       = clean($_POST['track'] ?? '');
$mode        = clean($_POST['mode'] ?? '');
$address     = clean($_POST['address'] ?? '');
$city        = clean($_POST['city'] ?? '');
$state       = clean($_POST['state'] ?? '');
$pincode     = clean($_POST['pincode'] ?? '');
$statement   = clean($_POST['statement'] ?? '');
$declaration = clean($_POST['declaration'] ?? '');

$interestsRaw = $_POST['interests'] ?? [];
$interests = [];
if (is_array($interestsRaw)) {
    foreach ($interestsRaw as $item) {
        $cleaned = clean((string)$item);
        if ($cleaned !== '') {
            $interests[] = $cleaned;
        }
    }
}

// Server-side validation
$errors = [];
if (strlen($fullName) < 3) {
    $errors[] = 'Full Name is required (at least 3 characters).';
}
if (!preg_match('/^[1-4][A-Z]{2}\d{2}[A-Z]{2}\d{3}$/', $usn)) {
    $errors[] = 'A valid 10-character VTU USN is required.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid Email Address is required.';
}
if (!preg_match('/^[6-9]\d{9}$/', $phone)) {
    $errors[] = 'A valid 10-digit Mobile Number is required.';
}
if ($dobRaw === '') {
    $errors[] = 'Date of Birth is required.';
}
if ($gender === '' || $branch === '' || $semester === '' || $track === '' || $mode === '') {
    $errors[] = 'Please complete all academic and selection fields.';
}
if (empty($interests)) {
    $errors[] = 'Select at least one area of interest.';
}
if (strlen($address) < 5 || strlen($city) < 2 || $state === '' || !preg_match('/^\d{6}$/', $pincode)) {
    $errors[] = 'Please provide a complete address with a 6-digit PIN code.';
}
if ($declaration !== 'Agreed') {
    $errors[] = 'Declaration agreement is required.';
}

// Format date cleanly if valid
$dobFormatted = clean($dobRaw);
if ($dobRaw !== '') {
    $dt = DateTime::createFromFormat('Y-m-d', $dobRaw);
    if ($dt) {
        $dobFormatted = $dt->format('d M Y');
    }
}

$submittedAt = date('d M Y, h:i A \I\S\T');
$refId = 'REG-' . date('Y') . '-' . strtoupper(substr(md5($usn . $email . microtime(true)), 0, 6));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Application Receipt | <?php echo $refId; ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div class="page-wrap">
    <header class="app-header">
      <div>
        <span class="eyebrow">BCSL504 Web Technology Lab • Assignment 2</span>
        <h1><?php echo empty($errors) ? 'Registration Acknowledgement' : 'Submission Incomplete'; ?></h1>
        <p>Server-side PHP Form Processing &amp; Formatted Display</p>
      </div>
    </header>

    <main class="card">
      <?php if (!empty($errors)): ?>
        <div class="alert-error" style="display: block;">
          <strong>Please fix the following errors:</strong>
          <ul style="margin-top: 8px; padding-left: 18px;">
            <?php foreach ($errors as $err): ?>
              <li><?php echo $err; ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <a href="index.html" class="btn btn-primary">← Back to Registration Form</a>
      <?php else: ?>
        <div class="status-banner">
          <div>
            <strong>Application Submitted Successfully</strong>
            <span>Received on <?php echo $submittedAt; ?></span>
          </div>
          <span class="ref-badge">Ref: <?php echo $refId; ?></span>
        </div>

        <section class="form-section">
          <h2 class="form-section-title">1. Applicant Details</h2>
          <table class="summary-table">
            <tbody>
              <tr>
                <th>Full Name</th>
                <td><strong><?php echo $fullName; ?></strong></td>
              </tr>
              <tr>
                <th>USN</th>
                <td><?php echo $usn; ?></td>
              </tr>
              <tr>
                <th>Email Address</th>
                <td><?php echo $email; ?></td>
              </tr>
              <tr>
                <th>Mobile Number</th>
                <td>+91 <?php echo $phone; ?></td>
              </tr>
              <tr>
                <th>Date of Birth</th>
                <td><?php echo $dobFormatted; ?></td>
              </tr>
              <tr>
                <th>Gender</th>
                <td><?php echo $gender; ?></td>
              </tr>
            </tbody>
          </table>
        </section>

        <section class="form-section">
          <h2 class="form-section-title">2. Academic &amp; Workshop Details</h2>
          <table class="summary-table">
            <tbody>
              <tr>
                <th>Department / Branch</th>
                <td><?php echo $branch; ?></td>
              </tr>
              <tr>
                <th>Semester</th>
                <td><?php echo $semester; ?></td>
              </tr>
              <tr>
                <th>Selected Track</th>
                <td><strong><?php echo $track; ?></strong></td>
              </tr>
              <tr>
                <th>Preferred Mode</th>
                <td><?php echo $mode; ?></td>
              </tr>
              <tr>
                <th>Areas of Interest</th>
                <td>
                  <div class="chip-list">
                    <?php foreach ($interests as $interest): ?>
                      <span class="chip"><?php echo $interest; ?></span>
                    <?php endforeach; ?>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </section>

        <section class="form-section">
          <h2 class="form-section-title">3. Address &amp; Statement</h2>
          <table class="summary-table">
            <tbody>
              <tr>
                <th>Address</th>
                <td><?php echo $address . ', ' . $city . ', ' . $state . ' – ' . $pincode; ?></td>
              </tr>
              <tr>
                <th>Statement of Interest</th>
                <td><?php echo $statement !== '' ? nl2br($statement) : '<em style="color:#64748b;">Not provided</em>'; ?></td>
              </tr>
              <tr>
                <th>Declaration</th>
                <td>Accepted &amp; Confirmed</td>
              </tr>
            </tbody>
          </table>
        </section>

        <div class="btn-row no-print">
          <button type="button" class="btn btn-primary" onclick="window.print()">🖨 Print / Save Receipt PDF</button>
          <a href="index.html" class="btn btn-outline">← Submit Another Application</a>
        </div>
      <?php endif; ?>
    </main>

    <footer class="page-footer">
      BCSL504 Web Technology Lab • Assignment 2 • Processed via PHP <?php echo phpversion(); ?>
    </footer>
  </div>
</body>
</html>
