<?php
function clean($v){ return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8'); }
$ok = $_SERVER['REQUEST_METHOD'] === 'POST';
$name=clean($_POST['name']??''); $email=trim($_POST['email']??''); $phone=clean($_POST['phone']??'');
$dob=clean($_POST['dob']??''); $gender=clean($_POST['gender']??''); $course=clean($_POST['course']??'');
$address=nl2br(clean($_POST['address']??''));
$interests = isset($_POST['interests']) ? implode(', ', array_map('clean', $_POST['interests'])) : 'None';
if(!$name || !filter_var($email,FILTER_VALIDATE_EMAIL) || !preg_match('/^[6-9]\d{9}$/',$phone) || !$dob || !$gender || !$course) $ok=false;
$email=clean($email);
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Registration Result</title><link rel="stylesheet" href="style.css"></head><body>
<div class="wrap card">
<?php if($ok): ?>
  <h1>Registration Successful</h1><p class="ok">Thank you, <?= $name ?>. Your details are below.</p>
  <table>
    <tr><th>Name</th><td><?= $name ?></td></tr><tr><th>Email</th><td><?= $email ?></td></tr>
    <tr><th>Mobile</th><td><?= $phone ?></td></tr><tr><th>Date of birth</th><td><?= $dob ?></td></tr>
    <tr><th>Gender</th><td><?= $gender ?></td></tr><tr><th>Course</th><td><?= $course ?></td></tr>
    <tr><th>Interests</th><td><?= $interests ?></td></tr><tr><th>Address</th><td><?= $address ?></td></tr>
    <tr><th>Submitted on</th><td><?= date('d M Y, h:i A') ?></td></tr>
  </table>
  <button class="btn" onclick="window.print()">Print</button> <a class="btn" href="index.html">New registration</a>
<?php else: ?>
  <h1>Submission failed</h1><p class="bad">Some fields were missing or invalid. Please go back and try again.</p>
  <a class="btn" href="index.html">Back to form</a>
<?php endif; ?>
</div></body></html>
