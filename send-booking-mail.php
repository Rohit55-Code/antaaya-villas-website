<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
require __DIR__ . '/config.php'; // copy config.example.php → config.php and fill in real values

header('Content-Type: text/plain');

// ── Collect & sanitize input ──────────────────────────────────
function clean($val)
{
  return htmlspecialchars(strip_tags(trim($val ?? '')));
}

$fullname    = clean($_POST['fullname'] ?? '');
$mobile      = clean($_POST['mobile'] ?? '');
$email       = clean($_POST['email'] ?? '');
$city        = clean($_POST['city'] ?? '');
$state       = clean($_POST['state'] ?? '');
$country     = clean($_POST['country'] ?? '');
$dob         = clean($_POST['dob'] ?? '');
$pan         = clean($_POST['pan'] ?? '');
$occupation  = clean($_POST['occupation'] ?? '');
$villaType   = clean($_POST['villaType'] ?? '');
$intendedUse = clean($_POST['intendedUse'] ?? '');
$visitMode   = clean($_POST['visitMode'] ?? '');
$visitDate   = clean($_POST['visitDate'] ?? '');
$visitTime   = clean($_POST['visitTime'] ?? '');
$vision      = clean($_POST['vision'] ?? '');
$submitted   = date('d M Y, h:i A');

// ── Required field check ──────────────────────────────────────
if (!$fullname || !$mobile || !$email || !$city || !$state || !$country || !$occupation || !$villaType || !$visitMode || !$visitDate || !$visitTime) {
  echo 'error:All required fields must be filled.';
  exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  echo 'error:Invalid email address.';
  exit;
}

// ── Label maps ────────────────────────────────────────────────
$villaLabels = ['4.5bhk' => '4.5 BHK Villa – Premium · Open Views', '9bhk' => '9 BHK Villa – Prestige · Elevated Living'];
$useLabels   = ['weekend' => 'Weekend Retreat', 'investment' => 'Smart Investment', 'family' => 'Family Residence', 'hospitality' => 'Hospitality Investment'];
$modeLabels  = ['site' => 'Schedule a Personal Tour', 'callback' => 'Connect With Antaaya', 'whatsapp' => 'Personal Assistance Chat'];

$villaLabel = $villaLabels[$villaType]   ?? ucfirst($villaType);
$useLabel   = $useLabels[$intendedUse]   ?? ucfirst($intendedUse);
$modeLabel  = $modeLabels[$visitMode]    ?? ucfirst($visitMode);

// ── Save to Google Sheet via GET ─────────────────────────────
$gsUrl = GAS_BOOKING_URL;

$gsParams = http_build_query([
  'fullname'    => $fullname,
  'mobile'      => $mobile,
  'email'       => $email,
  'city'        => $city,
  'state'       => $state,
  'country'     => $country,
  'dob'         => $dob,
  'pan'         => $pan,
  'occupation'  => $occupation,
  'villaType'   => $villaLabel,
  'intendedUse' => $useLabel,
  'visitMode'   => $modeLabel,
  'visitDate'   => $visitDate,
  'visitTime'   => $visitTime,
  'vision'      => $vision,
  'submitted'   => $submitted,
]);

$ch = curl_init($gsUrl . '?' . $gsParams);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 1); // short timeout to avoid waiting for response
curl_exec($ch);
curl_close($ch);

// ── Build HTML email ─────────────────────────────────────────
function row($label, $value, $accent = false)
{
  $color = $accent ? '#4f9b12' : '#1A1610';
  $bg    = $accent ? '#f0f9e8' : '#ffffff';
  return "
    <tr>
      <td style='padding:10px 16px;background:{$bg};border-bottom:1px solid #f0f0f0;width:38%;font-family:Jost,sans-serif;font-size:13px;color:#6b7280;letter-spacing:.05em;text-transform:uppercase;font-weight:500;'>{$label}</td>
      <td style='padding:10px 16px;background:{$bg};border-bottom:1px solid #f0f0f0;font-family:Jost,sans-serif;font-size:14px;color:{$color};font-weight:500;'>" . ($value ?: '<span style="color:#bbb;font-style:italic;">Not provided</span>') . "</td>
    </tr>";
}

$htmlBody = '
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>New Villa Booking Enquiry</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f4;font-family:Jost,Arial,sans-serif;">

  <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f4;padding:30px 0;">
    <tr><td align="center">
      <table width="620" cellpadding="0" cellspacing="0" style="max-width:620px;width:100%;background:#ffffff;border-radius:4px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.08);">

        <!-- HEADER -->
        <tr>
          <td style="background:linear-gradient(135deg,#1A1610 0%,#2d2518 60%,#3a3020 100%);padding:40px 40px 32px;text-align:center;">
            <p style="margin:0 0 8px;font-family:Jost,sans-serif;font-size:10px;letter-spacing:.35em;text-transform:uppercase;color:#4f9b12;">Antaaya Villas · Lonavala</p>
            <h1 style="margin:0;font-size:28px;font-weight:300;color:#ffffff;letter-spacing:-.01em;line-height:1.2;">New Villa Booking<br><em style="font-style:italic;color:#4f9b12;">Enquiry Received</em></h1>
            <div style="width:40px;height:1px;background:#4f9b12;margin:18px auto 0;"></div>
          </td>
        </tr>

        <!-- TIMESTAMP BADGE -->
        <tr>
          <td style="background:#4f9b12;padding:10px 40px;text-align:center;">
            <p style="margin:0;font-family:Jost,sans-serif;font-size:11px;letter-spacing:.15em;text-transform:uppercase;color:#ffffff;">Submitted on ' . $submitted . '</p>
          </td>
        </tr>

        <!-- SECTION: Applicant -->
        <tr>
          <td style="padding:28px 40px 0;">
            <p style="margin:0 0 14px;font-family:Jost,sans-serif;font-size:10px;letter-spacing:.3em;text-transform:uppercase;color:#4f9b12;font-weight:600;">01 — Applicant Information</p>
          </td>
        </tr>
        <tr>
          <td style="padding:0 40px;">
            <table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e8e8e8;border-radius:4px;overflow:hidden;">
              ' . row('Full Name', $fullname, true)
  . row('Mobile', $mobile)
  . row('Email', $email)
  . row('City', $city)
  . row('State', $state)
  . row('Country', $country)
  . row('Date of Birth', $dob)
  . row('PAN Number', $pan)
  . row('Occupation', $occupation) . '
            </table>
          </td>
        </tr>

        <!-- SECTION: Villa Preferences -->
        <tr>
          <td style="padding:28px 40px 0;">
            <p style="margin:0 0 14px;font-family:Jost,sans-serif;font-size:10px;letter-spacing:.3em;text-transform:uppercase;color:#4f9b12;font-weight:600;">02 — Villa &amp; Investment Preferences</p>
          </td>
        </tr>
        <tr>
          <td style="padding:0 40px;">
            <table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e8e8e8;border-radius:4px;overflow:hidden;">
              ' . row('Villa Type', $villaLabel, true)
  . row('Intended Use', $useLabel) . '
            </table>
          </td>
        </tr>

        <!-- SECTION: Experience -->
        <tr>
          <td style="padding:28px 40px 0;">
            <p style="margin:0 0 14px;font-family:Jost,sans-serif;font-size:10px;letter-spacing:.3em;text-transform:uppercase;color:#4f9b12;font-weight:600;">03 — Schedule &amp; Experience</p>
          </td>
        </tr>
        <tr>
          <td style="padding:0 40px 28px;">
            <table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e8e8e8;border-radius:4px;overflow:hidden;">
              ' . row('Preferred Mode', $modeLabel, true)
  . row('Visit Date', $visitDate)
  . row('Time Slot', $visitTime)
  . row('Vision / Notes', $vision) . '
            </table>
          </td>
        </tr>

        <!-- CTA NOTE -->
        <tr>
          <td style="padding:0 40px 28px;">
            <table width="100%" cellpadding="0" cellspacing="0" style="background:#f0f9e8;border-left:3px solid #4f9b12;border-radius:0 4px 4px 0;">
              <tr>
                <td style="padding:16px 20px;">
                  <p style="margin:0;font-family:Jost,sans-serif;font-size:13px;color:#1A1610;line-height:1.6;">
                    <strong style="color:#4f9b12;">Action Required:</strong> Please contact <strong>' . $fullname . '</strong> at <strong>' . $mobile . '</strong> or <strong>' . $email . '</strong> within 24 hours to confirm the visit details.
                  </p>
                </td>
              </tr>
            </table>
          </td>
        </tr>

        <!-- FOOTER -->
        <tr>
          <td style="background:#1A1610;padding:24px 40px;text-align:center;">
            <p style="margin:0 0 4px;font-family:Jost,sans-serif;font-size:12px;color:#ffffff;letter-spacing:.1em;">ANTAAYA VILLAS · LONAVALA</p>
            <p style="margin:0;font-family:Jost,sans-serif;font-size:11px;color:#4f9b12;letter-spacing:.05em;">NH-4 Mumbai–Pune Highway · Lonavala, Maharashtra 410405</p>
            <p style="margin:8px 0 0;font-family:Jost,sans-serif;font-size:11px;color:rgba(255,255,255,0.45);">This is an automated notification from AVL Antaaya Booking System.</p>
          </td>
        </tr>

      </table>
    </td></tr>
  </table>

</body>
</html>';

// ── Send via PHPMailer ────────────────────────────────────────
$mail = new PHPMailer(true);
try {
  $mail->isSMTP();
  $mail->Host       = SMTP_HOST;
  $mail->SMTPAuth   = true;
  $mail->Username   = SMTP_USERNAME;
  $mail->Password   = SMTP_PASSWORD;
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
  $mail->Port       = SMTP_PORT;

  $mail->setFrom(SMTP_USERNAME, 'AVL Antaaya Booking');
  $mail->addAddress(SMTP_USERNAME, 'AVL Team');  // team inbox
  $mail->addReplyTo($email, $fullname);

  $mail->CharSet = 'UTF-8';   // ← must be first
  $mail->isHTML(true);
  $mail->Subject = "Villa Booking Enquiry - {$fullname} | {$villaLabel}";
  $mail->Body    = $htmlBody;
  $mail->AltBody = "New booking enquiry from {$fullname}\nMobile: {$mobile}\nEmail: {$email}\nVilla: {$villaLabel}\nVisit Date: {$visitDate} {$visitTime}";

  $mail->send();
  echo 'success:Booking enquiry submitted successfully!';
} catch (Exception $e) {
  echo 'error:Mail delivery failed. Please try again later.';
}
