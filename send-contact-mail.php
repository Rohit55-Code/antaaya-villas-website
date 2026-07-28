<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
require __DIR__ . '/config.php'; // copy config.example.php → config.php and fill in real values

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  $first_name  = htmlspecialchars(trim($_POST['first_name'] ?? ''));
  $last_name   = htmlspecialchars(trim($_POST['last_name'] ?? ''));
  $contact     = htmlspecialchars(trim($_POST['contact'] ?? ''));
  $email       = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
  $user_type   = htmlspecialchars(trim($_POST['user-type'] ?? ''));
  $updates     = isset($_POST['updates']) ? "Yes" : "No";
  $submitted   = date('d-m-Y H:i:s');
  $full_name   = $first_name . ' ' . $last_name;

  if (empty($first_name) || empty($last_name) || empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "error:Please fill all required fields with a valid email.";
    exit;
  }

  // ── 1. SEND TO GOOGLE SHEETS (same sheet as index form) ──────────────────
  $gas_url = GAS_CONTACT_URL;

  $post_data = http_build_query([
    'full_name'   => $full_name,
    'contact'     => $contact,
    'email'       => $email,
    'user_type'   => $user_type,
    'updates'     => $updates,
    'submitted'   => $submitted
  ]);

  $ch = curl_init($gas_url);
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, false);  // ← true to false
  curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
  curl_setopt($ch, CURLOPT_TIMEOUT, 1);             // ← add this line
  curl_exec($ch);
  curl_close($ch);

  // ── 2. SEND EMAIL ─────────────────────────────────────────────────────────
  $mail = new PHPMailer(true);

  try {
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USERNAME;
    $mail->Password   = SMTP_PASSWORD;
    $mail->SMTPSecure = 'tls';
    $mail->Port       = SMTP_PORT;

    $mail->setFrom(SMTP_USERNAME, 'Antaaya Villas');
    $mail->addAddress(SMTP_USERNAME, 'Akruti AVL Team');
    $mail->addReplyTo($email, $full_name);

    $mail->CharSet = 'UTF-8';
    $mail->isHTML(true);
    $mail->Subject = "New Contact Enquiry — $full_name";

    $mail->Body = '
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <style>
    body { margin:0; padding:0; background:#f0f0f0; font-family: Montserrat, Arial, sans-serif; }
    .wrapper { background:#f0f0f0; padding: 30px 15px; }
    .card { background:#ffffff; max-width:620px; margin:0 auto; border-radius:12px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.12); }
    .header { background:#242424; padding: 28px 32px; text-align:center; }
    .header::after { content:""; display:block; height:3px; background: linear-gradient(90deg, transparent, #fff, transparent); margin-top:20px; }
    .header-logo-text { color:#fff; font-size:11px; font-weight:700; letter-spacing:0.25em; text-transform:uppercase; margin-bottom:6px; }
    .header h1 { color:#ffffff; font-size:20px; font-weight:700; margin:0; letter-spacing:0.05em; }
    .intro { padding: 28px 32px 10px; }
    .intro p { color:#333; font-size:14px; margin:0 0 6px; line-height:1.6; }
    .intro strong { color:#000; }
    .table-wrap { padding: 16px 32px 28px; }
    table { width:100%; border-collapse:collapse; }
    th { background:#242424; color:#fff; font-size:12px; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; padding:10px 14px; text-align:left; }
    td { padding:11px 14px; font-size:14px; color:#333; border-bottom:1px solid #eeeeee; vertical-align:top; }
    td:first-child { color:#000; font-weight:600; width:38%; }
    tr:last-child td { border-bottom:none; }
    tr:nth-child(even) td { background:#f8f8f8; }
    .footer { background:#242424; padding:18px 32px; text-align:center; }
    .footer p { color:#fff; font-size:11px; margin:0; letter-spacing:0.05em; }
    .footer span { color:#fff; }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="card">

      <div class="header">
        <div class="header-logo-text">Antaaya Villas &middot; Lonavala</div>
        <h1>New Contact Enquiry Received</h1>
      </div>

      <div class="intro">
        <p>Hi Team,</p>
        <p><strong>' . $full_name . '</strong> has submitted a contact enquiry on the website.</p>
      </div>

      <div class="table-wrap">
        <table>
          <tr>
            <th>Field</th>
            <th>Details</th>
          </tr>
          <tr><td>Name</td><td>' . $full_name . '</td></tr>
          <tr><td>Contact</td><td>' . $contact . '</td></tr>
          <tr><td>Email</td><td>' . $email . '</td></tr>
          <tr><td>Looking For</td><td>' . $user_type . '</td></tr>
          <tr><td>Subscribe Updates</td><td>' . $updates . '</td></tr>
          <tr><td>Submitted At</td><td>' . $submitted . '</td></tr>
        </table>
      </div>

      <div class="footer">
        <p><span>Antaaya Villas</span> &middot; Akruti Developer &mdash; Automated Notification</p>
      </div>

    </div>
  </div>
</body>
</html>';

    $mail->AltBody = "New Contact Enquiry\n\nName: $full_name\nContact: $contact\nEmail: $email\nLooking For: $user_type\nSubscribe: $updates\nSubmitted: $submitted";

    $mail->send();
    echo "success:Thank you! We'll be in touch soon.";
  } catch (Exception $e) {
    error_log("Mailer Error: " . $mail->ErrorInfo);
    echo "error:Mail failed. Please try again or call us directly.";
  }
} else {
  echo "error:Invalid request.";
}
