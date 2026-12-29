<?php

require_once __DIR__ . '/includes/db.php';

$username = 'admin';
$password = 'YourOwnPrivatePassword123';

$password_hash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$stmt = $conn->prepare(
    "INSERT INTO admins (username, password_hash)
     VALUES (?, ?)"
);

$stmt->bind_param("ss", $username, $password_hash);

if ($stmt->execute()) {
    echo "Admin Created Successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();

?>