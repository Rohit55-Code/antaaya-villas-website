<?php
/**
 * Copy this file to config.php and fill in your real values.
 * config.php is gitignored and must NEVER be committed.
 */

// Gmail / Google Workspace SMTP (used for both booking and contact forms)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USERNAME', 'your-email@example.com');
define('SMTP_PASSWORD', 'your-16-char-app-password');
define('SMTP_PORT', 587);

// Google Apps Script Web App URLs (Google Sheets logging)
define('GAS_BOOKING_URL', 'https://script.google.com/macros/s/YOUR_BOOKING_SCRIPT_ID/exec');
define('GAS_CONTACT_URL', 'https://script.google.com/macros/s/YOUR_CONTACT_SCRIPT_ID/exec');
