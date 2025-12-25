<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$title = "Home - MyShop";
$content = "home_content.php";

include 'layout.php';
