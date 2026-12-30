# Online Student Registration Portal

Web Technology Laboratory programming assignment (5 marks) by **Bhaskar C H – 4GH24CS021**,
Government Engineering College, Hassan (VTU).

A web application built with **HTML, CSS, JavaScript, jQuery and PHP** for an online
student registration form. The form accepts student information, validates it in the
browser with JavaScript/jQuery and again on the server with PHP, and on success displays
the submitted information with formatting/styling in the browser, with a Print / Save-as-PDF option.

## Files
- `index.php` — registration form (personal, course, address & interests)
- `process.php` — PHP server-side validation and formatted success display
- `style.css` — responsive styling, success/error alerts, print styles
- `script.js` — jQuery client-side validation and confirmation

## Run locally (XAMPP)
1. Copy this folder into `C:\xampp\htdocs\student-registration-portal`
2. Start Apache in the XAMPP control panel
3. Open http://localhost/student-registration-portal/

## Hosting
Hosted on a PHP-capable cloud platform. GitHub Pages cannot run PHP,
so a PHP host (or Vercel's PHP runtime) is used for the live application;
this repository holds the complete source code.
