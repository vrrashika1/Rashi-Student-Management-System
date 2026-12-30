<?php
/**
 * Authentication Check
 * Rashi Student Management System
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check whether admin is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
?>