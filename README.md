<div align="center">

# 🌿 Antaaya Villas — Luxury Villa Website

**A multi-page luxury real estate website for a villa community in Lonavala — set against the beauty of nature, built to match.**

🔗 [**Live Site**](https://antaayavillas.com/) &nbsp;·&nbsp; 🏡 9 Pages &nbsp;·&nbsp; ✉️ 2 Working Enquiry Forms

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat-square&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat-square&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![PHPMailer](https://img.shields.io/badge/PHPMailer-4B8BBE?style=flat-square)

</div>

---

## 🌄 About

**Antaaya Villas** is a luxury villa community on the Mumbai–Pune highway in Lonavala, Maharashtra — "the beauty of nature," as the site's own hero line puts it. This is the full marketing website: villa showcase, local attractions, an exclusive club section, and booking/contact enquiry forms wired to real email delivery and Google Sheets logging.

Built as part of my ongoing work at Akruti Developer Ltd.

---

## 🖼️ Preview

<div align="center">

### Live Demo full Website
![Homepage screenshot](assets/screenshots/welcome.gif), ![Homepage screenshot](assets/screenshots/home-page.gif), ![Homepage screenshot](assets/screenshots/booking-page.gif), ![Homepage screenshot](assets/screenshots/about-page.gif), ![Homepage screenshot](assets/screenshots/attraction-page.gif), ![Homepage screenshot](assets/screenshots/avlclub-page.gif), ![Homepage screenshot](assets/screenshots/contact-page.gif)

### some more screenshot
![Site walkthrough GIF](assets/screenshots/attraction.png), ![Site walkthrough GIF](assets/screenshots/connecting-place.png), ![Site walkthrough GIF](assets/screenshots/avl-amenities.png), ![Site walkthrough GIF](assets/screenshots/footer.png)

### core project
![Site walkthrough GIF](assets/screenshots/booking.png), ![Site walkthrough GIF](assets/screenshots/booking-form.png), ![Site walkthrough GIF](assets/screenshots/roi.png), ![Site walkthrough GIF](assets/screenshots/roi2.png)

### Mobile View
<img src="assets/screenshots/mobile-welcome.png" width="320" alt="Mobile view screenshot"/>, <img src="assets/screenshots/mobile-attraction.png" width="320" alt="Mobile view screenshot"/>, <img src="assets/screenshots/mobile-booking.png" width="320" alt="Mobile view screenshot"/>, <img src="assets/screenshots/mobile-avlclub.png" width="320" alt="Mobile view screenshot"/>, <img src="assets/screenshots/mobile-home2.png" width="320" alt="Mobile view screenshot"/>, <img src="assets/screenshots/mobile-home.png" width="320" alt="Mobile view screenshot"/>

</div>

---

## 🧭 Pages

| Page | Purpose |
|---|---|
| `home.html` / `index.html` | Landing / hero page — "Beauty of Nature" |
| `about.html` | About Antaaya Villas |
| `attractions.html` | Local attractions around Lonavala |
| `avlclub.html` | AVL Club — exclusive resident amenities |
| `booking.html` | Villa booking / site visit enquiry |
| `contact.html` | General contact enquiry |
| `privacy.html` | Privacy policy |
| `terms.html` | Terms & conditions |

---

## ✨ Features

- 🏞️ Nature-forward visual design matching the brand's Lonavala hillside setting
- ✉️ Two working PHP + PHPMailer forms — villa booking enquiry and general contact — each sending a styled HTML email notification and logging to Google Sheets via Apps Script
- 📎 Structured, branded HTML email templates (not plain-text notifications) for both forms
- 📱 Fully responsive across desktop, tablet, and mobile
- 🎬 Video-supported hero sections

---

## 🛠️ Tech Stack

**Frontend:** HTML5 · CSS3 · Vanilla JavaScript

**Backend:** PHP + [PHPMailer](https://github.com/PHPMailer/PHPMailer) over Gmail/Google Workspace SMTP, with submissions also logged to Google Sheets via Apps Script webhooks

| File | Handles |
|---|---|
| `send-booking-mail.php` | Villa booking enquiry — full applicant + visit details, HTML email + Sheets log |
| `send-contact-mail.php` | General contact form — HTML email + Sheets log |

---

## 🔐 Configuration

Real SMTP credentials and Google Apps Script URLs are **not included** in this repo — they live on website `antaayavillas.com`.

```bash
cp config.example.php config.php
# then fill in your own SMTP credentials and Apps Script URLs in config.php
```

`config.example.php` shows exactly what's needed:
```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USERNAME', 'your-email@example.com');
define('SMTP_PASSWORD', 'your-16-char-app-password');
define('SMTP_PORT', 587);
define('GAS_BOOKING_URL', 'https://script.google.com/macros/s/YOUR_BOOKING_SCRIPT_ID/exec');
define('GAS_CONTACT_URL', 'https://script.google.com/macros/s/YOUR_CONTACT_SCRIPT_ID/exec');
```

---

## 📁 Project Structure

```
antaaya-villas-website/
├── index.html / home.html        # Landing pages
├── about.html
├── attractions.html
├── avlclub.html
├── booking.html                  # Villa booking form
├── contact.html                  # Contact form
├── privacy.html / terms.html
├── send-booking-mail.php         # Booking form handler
├── send-contact-mail.php         # Contact form handler
├── config.example.php            # Config template (safe to commit)
├── config.php                    # Real credentials — gitignored, not in repo
├── vendor/phpmailer/              # PHPMailer library
├── assets/screenshots/            # README preview images
├── image/                          # Villa photography, brand assets
├── video/                          # Hero background video
└── fonts/                          # Custom typography
```

---

## 📌 Notes

This repo reflects the site's earlier structure. A separate add-on website for advanced villa configurator build (multiple layout variants, interactive floor plan overlays, PDF brochure export) exists as a follow-on project.

<div align="center">

**[🔗 View Live Site](https://antaayavillas.com/)**

</div>
