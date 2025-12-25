<?php
session_start();
include 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$title = "Profile - MyShop";
$content = "profile_content.php"; // we will create this file
include 'layout.php';
