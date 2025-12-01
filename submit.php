<?php
// submit.php
// Only accept POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// helper to safely get POST values
function get_post($key) {
    return isset($_POST[$key]) ? trim($_POST[$key]) : '';
}

// retrieve and sanitize for output
$name    = htmlspecialchars(get_post('name'));
$email   = htmlspecialchars(get_post('email'));
$phone   = htmlspecialchars(get_post('phone'));
$course  = htmlspecialchars(get_post('course'));
$gender  = htmlspecialchars(get_post('gender'));
$address = htmlspecialchars(get_post('address'));

// Compose text data to be stored (plain text)
$entry = "----- NEW REGISTRATION -----\n";
$entry .= "Name   : $name\n";
$entry .= "Email  : $email\n";
$entry .= "Phone  : $phone\n";
$entry .= "Course : $course\n";
$entry .= "Gender : $gender\n";
$entry .= "Address: $address\n";
$entry .= "Timestamp: " . date("Y-m-d H:i:s") . "\n";
$entry .= "-----------------------------\n\n";

// Write to data.txt in same directory as this file
$path = __DIR__ . DIRECTORY_SEPARATOR . "data.txt";

$written = false;
$errorMsg = '';
// open, lock, write, close (append mode)
if ($fp = @fopen($path, 'a')) {
    if (flock($fp, LOCK_EX)) { // exclusive lock
        if (fwrite($fp, $entry) !== false) {
            $written = true;
        } else {
            $errorMsg = "Failed to write to file.";
        }
        flock($fp, LOCK_UN);
    } else {
        $errorMsg = "Could not lock the file for writing.";
    }
    fclose($fp);
} else {
    $errorMsg = "Could not open data file for appending. Check permissions.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Submission Result</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    /* small overrides for the result box */
    .result-box { width: 480px; margin: 40px auto; background:#fff; padding:20px; border-radius:6px; box-shadow:0 6px 20px rgba(0,0,0,0.06); }
    .success { color: #1b5e20; text-align:center; font-weight:700; }
    .error { color: #b00020; text-align:center; font-weight:700; }
    .field { margin-top:10px; }
    .back { display:block; margin-top:18px; text-align:center; }
  </style>
</head>
<body>
  <div class="result-box">
    <?php if ($written): ?>
      <h2 class="success">Registration Successful ✅</h2>
      <div class="field"><strong>Name:</strong> <?= $name ?></div>
      <div class="field"><strong>Email:</strong> <?= $email ?></div>
      <div class="field"><strong>Phone:</strong> <?= $phone ?></div>
      <div class="field"><strong>Course:</strong> <?= $course ?></div>
      <div class="field"><strong>Gender:</strong> <?= $gender ?></div>
      <div class="field"><strong>Address:</strong> <?= nl2br($address) ?></div>

      <p style="color:green; margin-top:12px;">Data stored in <code>data.txt</code></p>
    <?php else: ?>
      <h2 class="error">Submission failed</h2>
      <p style="color:#900;"><?= htmlspecialchars($errorMsg) ?></p>
    <?php endif; ?>

    <a class="back" href="index.html">← Back to form</a>
  </div>
</body>
</html>
