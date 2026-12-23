<?php
/**
 * Rashi - Student Management System
 * Session-based data store (NO database used today).
 * Handles shared helpers, initial sample data, and validation rules.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Helper: Safely escape output using htmlspecialchars()
 */
function h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Initialize default admin profile in session
if (!isset($_SESSION['admin'])) {
    $_SESSION['admin'] = [
        'name'       => 'Rashi Verma',
        'email'      => 'admin@rashi.edu',
        'role'       => 'Chief Academic Administrator',
        'department' => 'Office of the Registrar',
        'phone'      => '9840123456',
    ];
}

// Initialize default courses in session (no database)
if (!isset($_SESSION['courses'])) {
    $_SESSION['courses'] = [
        [
            'id' => 1,
            'name' => 'B.Sc Computer Science',
            'code' => 'CS101',
            'department' => 'Computer Science',
            'duration' => '3 Years',
            'description' => 'Core programming, algorithms, databases, and software engineering.',
        ],
        [
            'id' => 2,
            'name' => 'BCA (Computer Applications)',
            'code' => 'CA201',
            'department' => 'Computer Applications',
            'duration' => '3 Years',
            'description' => 'Web technologies, mobile development, and enterprise applications.',
        ],
        [
            'id' => 3,
            'name' => 'B.Com (General)',
            'code' => 'CM301',
            'department' => 'Commerce',
            'duration' => '3 Years',
            'description' => 'Financial accounting, taxation, banking, and corporate finance.',
        ],
        [
            'id' => 4,
            'name' => 'BBA (Business Administration)',
            'code' => 'BA401',
            'department' => 'Management',
            'duration' => '3 Years',
            'description' => 'Marketing, HR operations, and organizational strategy.',
        ],
        [
            'id' => 5,
            'name' => 'B.E Electronics & Communication',
            'code' => 'EC501',
            'department' => 'Electronics',
            'duration' => '4 Years',
            'description' => 'Digital circuits, embedded systems, and wireless networks.',
        ],
        [
            'id' => 6,
            'name' => 'M.Sc Data Science',
            'code' => 'DS601',
            'department' => 'Computer Science',
            'duration' => '2 Years',
            'description' => 'Statistics, machine learning, and data engineering.',
        ],
    ];
}

// Initialize default students in session (no database)
if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [
        [
            'id' => 1,
            'roll_number' => 'CS-101',
            'register_number' => '25CS001',
            'student_name' => 'Ananya Krishnan',
            'email' => 'ananya.k@rashi.edu',
            'phone' => '9841201122',
            'admission_date' => '2025-07-14',
            'gender' => 'Female',
            'department' => 'Computer Science',
            'year' => '2nd Year',
            'course_id' => 1,
            'address' => '14 Anna Salai, Teynampet, Chennai, Tamil Nadu 600018',
        ],
        [
            'id' => 2,
            'roll_number' => 'CA-201',
            'register_number' => '25CA004',
            'student_name' => 'Karthik Subramanian',
            'email' => 'karthik.s@rashi.edu',
            'phone' => '8754309981',
            'admission_date' => '2025-07-16',
            'gender' => 'Male',
            'department' => 'Computer Applications',
            'year' => '2nd Year',
            'course_id' => 2,
            'address' => '27 Race Course Road, Coimbatore, Tamil Nadu 641018',
        ],
        [
            'id' => 3,
            'roll_number' => 'CM-301',
            'register_number' => '24CM009',
            'student_name' => 'Priya Dharshini',
            'email' => 'priya.d@rashi.edu',
            'phone' => '7397224410',
            'admission_date' => '2024-07-10',
            'gender' => 'Female',
            'department' => 'Commerce',
            'year' => '3rd Year',
            'course_id' => 3,
            'address' => '8 West Masi Street, Madurai, Tamil Nadu 625001',
        ],
        [
            'id' => 4,
            'roll_number' => 'BA-401',
            'register_number' => '26BA002',
            'student_name' => 'Rohan Nair',
            'email' => 'rohan.n@rashi.edu',
            'phone' => '6381557790',
            'admission_date' => '2026-06-22',
            'gender' => 'Male',
            'department' => 'Management',
            'year' => '1st Year',
            'course_id' => 4,
            'address' => '42 MG Road, Adyar, Chennai, Tamil Nadu 600020',
        ],
        [
            'id' => 5,
            'roll_number' => 'EC-501',
            'register_number' => '23EC007',
            'student_name' => 'Meera Rajesh',
            'email' => 'meera.r@rashi.edu',
            'phone' => '9443188205',
            'admission_date' => '2023-08-01',
            'gender' => 'Female',
            'department' => 'Electronics',
            'year' => '4th Year',
            'course_id' => 5,
            'address' => '19 Thillai Nagar, Tiruchirappalli, Tamil Nadu 620018',
        ],
        [
            'id' => 6,
            'roll_number' => 'DS-601',
            'register_number' => '25DS003',
            'student_name' => 'Vikramaditya Rao',
            'email' => 'vikram.r@rashi.edu',
            'phone' => '9003411298',
            'admission_date' => '2025-08-04',
            'gender' => 'Male',
            'department' => 'Computer Science',
            'year' => '1st Year',
            'course_id' => 6,
            'address' => '56 Velachery Main Road, Chennai, Tamil Nadu 600042',
        ],
    ];
}

function get_course_name(int $courseId): string {
    foreach ($_SESSION['courses'] as $course) {
        if ((int)$course['id'] === $courseId) {
            return $course['name'];
        }
    }
    return 'Unassigned';
}

function is_valid_date(string $dateStr): bool {
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $dateStr, $m)) {
        return false;
    }
    return checkdate((int)$m[2], (int)$m[3], (int)$m[1]);
}

/**
 * Validate Student POST data:
 * - No empty required values
 * - Unique Roll Number
 * - Unique Register Number
 * - Valid Email address
 * - Phone Number: 10 digits, MUST start with 6, 7, 8, or 9 (0-5 invalid)
 * - Valid Admission Date
 */
function validate_student_post(array $data, array $students, ?int $ignoreId = null): array {
    $errors = [];

    $rollNumber     = trim($data['roll_number'] ?? '');
    $registerNumber = trim($data['register_number'] ?? '');
    $studentName    = trim($data['student_name'] ?? '');
    $email          = trim($data['email'] ?? '');
    $phone          = trim($data['phone'] ?? '');
    $admissionDate  = trim($data['admission_date'] ?? '');
    $gender         = trim($data['gender'] ?? '');
    $department     = trim($data['department'] ?? '');
    $year           = trim($data['year'] ?? '');
    $courseId       = trim($data['course_id'] ?? '');
    $address        = trim($data['address'] ?? '');

    // 1. Roll Number (required + unique)
    if ($rollNumber === '') {
        $errors['roll_number'] = 'Roll Number is required.';
    } elseif (strlen($rollNumber) < 3 || strlen($rollNumber) > 30) {
        $errors['roll_number'] = 'Invalid Roll Number — must be 3 to 30 characters.';
    } else {
        foreach ($students as $student) {
            if ($ignoreId !== null && (int)$student['id'] === $ignoreId) {
                continue;
            }
            if (strcasecmp(trim($student['roll_number']), $rollNumber) === 0) {
                $errors['roll_number'] = 'Invalid Roll Number — "' . $rollNumber . '" already exists for ' . $student['student_name'] . '.';
                break;
            }
        }
    }

    // 2. Register Number (required + unique)
    if ($registerNumber === '') {
        $errors['register_number'] = 'Register Number is required.';
    } elseif (strlen($registerNumber) < 3 || strlen($registerNumber) > 30) {
        $errors['register_number'] = 'Invalid Register Number — must be 3 to 30 characters.';
    } else {
        foreach ($students as $student) {
            if ($ignoreId !== null && (int)$student['id'] === $ignoreId) {
                continue;
            }
            if (strcasecmp(trim($student['register_number']), $registerNumber) === 0) {
                $errors['register_number'] = 'Invalid Register Number — "' . $registerNumber . '" already exists for ' . $student['student_name'] . '.';
                break;
            }
        }
    }

    // 3. Student Name
    if ($studentName === '') {
        $errors['student_name'] = 'Student Name is required.';
    } elseif (strlen($studentName) < 2) {
        $errors['student_name'] = 'Student Name must be at least 2 characters.';
    }

    // 4. Email
    if ($email === '') {
        $errors['email'] = 'Email Address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid Email Address — please enter a valid email.';
    }

    // 5. Phone Number (must start with 6, 7, 8, or 9; 1-5 or 0 invalid)
    if ($phone === '') {
        $errors['phone'] = 'Phone Number is required.';
    } elseif (!preg_match('/^[0-9]+$/', $phone)) {
        $errors['phone'] = 'Invalid Phone Number — digits only (0-9).';
    } elseif (preg_match('/^[0-5]/', $phone)) {
        $errors['phone'] = 'Invalid Phone Number — cannot start with "' . $phone[0] . '". Phone number must start with 6, 7, 8, or 9.';
    } elseif (!preg_match('/^[6-9][0-9]{9}$/', $phone)) {
        $errors['phone'] = 'Invalid Phone Number — must be exactly 10 digits starting with 6, 7, 8, or 9.';
    }

    // 6. Admission Date
    if ($admissionDate === '') {
        $errors['admission_date'] = 'Admission Date is required.';
    } elseif (!is_valid_date($admissionDate)) {
        $errors['admission_date'] = 'Invalid Date — please select a valid calendar date.';
    }

    // 7. Other required dropdowns / address
    if ($gender === '') {
        $errors['gender'] = 'Please select gender.';
    }
    if ($department === '') {
        $errors['department'] = 'Please select a department.';
    }
    if ($year === '') {
        $errors['year'] = 'Please select year of study.';
    }
    if ($courseId === '' || !ctype_digit($courseId)) {
        $errors['course_id'] = 'Please choose an academic course.';
    }
    if ($address === '') {
        $errors['address'] = 'Residential address is required.';
    }

    return $errors;
}
