
<?php
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }


    $title = "History - MyShop";
    $content = 'history_content.php';
    include 'layout.php';
?>