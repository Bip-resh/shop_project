<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$title = "Add Items";
$content = "add_item_content.php";

include 'layout.php';
