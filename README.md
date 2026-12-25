# Rashi - Student Management System (Static Frontend)

A complete, responsive college mini-project frontend built with **HTML5**, **CSS3**, **Bootstrap 5.3**, **Bootstrap Icons**, and **vanilla JavaScript**.

No PHP, backend server, or database connection is required. Demo records are persisted locally in your browser using `localStorage`.

## How to Run with VS Code Live Server

1. Extract this folder and open `student-management-system/` in **VS Code**.
2. Install the **Live Server** extension by Ritwick Dey (if not already installed).
3. Right-click `index.html` (or `login.html`) and select **Open with Live Server**.

## Demo Login Credentials

- **Email:** `admin@rashi.edu`
- **Password:** `admin123` (or any 4+ character password for frontend demo)

## Folder Structure

```text
student-management-system/
├── index.html          # Admin Dashboard
├── login.html          # Admin Login Page
├── add-student.html    # Add New Student Form
├── students.html       # Student Directory (Search, Filter, View, Edit, Delete, CSV Export)
├── edit-student.html   # Edit Student Form
├── courses.html        # Course Management (Add, Edit, Delete)
├── profile.html        # Admin Profile & Database Table Planning
├── database-schema.sql # Planned MySQL tables with PK/FK constraints
├── css/
│   └── style.css       # Custom responsive styles
├── js/
│   └── script.js       # Client-side CRUD, validation, search & filters
└── images/
    ├── admin-avatar.jpg
    ├── campus-banner.jpg
    └── college-crest.jpg
```

## Future PHP & MySQL Integration

See `database-schema.sql` for the normalized `admins`, `courses`, and `students` schema with explicit Primary Keys and the `students.course_id → courses.course_id` Foreign Key relationship.
