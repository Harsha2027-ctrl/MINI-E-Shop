<?php
// This script checks if the person is an admin. 
// If not, it redirects them away immediately.

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    // Optional: Log an unauthorized access attempt here
    header("Location: index.php");
    exit();
}
?>