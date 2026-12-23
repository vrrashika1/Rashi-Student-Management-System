# Rashi - Student Management System (PHP Edition)

Converted from static HTML to **PHP 8+** with reusable includes, **POST** form handling, server-side validation, and `htmlspecialchars()` XSS-safe output. **No database is required today** — records are stored temporarily in PHP `$_SESSION`.

## How to Run in XAMPP (`htdocs`)

1. Copy the extracted `student-management-system/` folder into:
   - Windows: `C:\xampp\htdocs\student-management-system\`
   - macOS: `/Applications/XAMPP/htdocs/student-management-system/`
2. Open **XAMPP Control Panel** and start **Apache** (MySQL is NOT required today).
3. Open your browser and visit:
   - `http://localhost/student-management-system/index.php`

## Assignment Requirements Checklist

- [x] Project placed in `htdocs/` with all `.html` files renamed to `.php`
- [x] Reusable `includes/header.php`, `includes/navbar.php`, and `includes/footer.php` included in every page
- [x] Add Student, Edit Student, Course, Profile, and Login forms submit via `POST`
- [x] Server-side PHP validation in `includes/data.php`:
  - No empty required fields
  - **Unique Roll Number** check (duplicate shows `Invalid Roll Number`)
  - **Unique Register Number** check (duplicate shows `Invalid Register Number`)
  - **Phone Number** check: 10 digits, must start with `6`, `7`, `8`, or `9` (starting with `0–5` shows `Invalid Phone Number`)
  - **Email** validation via `filter_var($email, FILTER_VALIDATE_EMAIL)`
  - **Admission Date** validation via `checkdate()`
- [x] All submitted data rendered using `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')` (via helper `h()`)
- [x] No database connected today (PHP `$_SESSION` used)

## Folder Structure

```text
student-management-system/
├── index.php
├── students.php
├── add-student.php
├── edit-student.php
├── courses.php
├── profile.php
├── login.php
├── includes/
│   ├── data.php
│   ├── header.php
│   ├── navbar.php
│   └── footer.php
├── css/
│   └── style.css
├── js/
│   └── script.js
├── images/
│   ├── college-crest.jpg
│   ├── admin-avatar.jpg
│   └── campus-banner.jpg
├── database-schema.sql
└── README.md
```
