<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo $title ?? "MyShop"; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        html,
        body {
            height: 100%;
            width: 100%;
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
        }

        body {
            display: flex;
            background: #f4f7ff;
            overflow: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #343a40;
            color: white;
            height: 100%;
            position: fixed;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar .logo {
            font-size: 22px;
            text-align: center;
            padding: 20px;
            border-bottom: 1px solid #495057;
        }

        .sidebar a {
            color: white;
            padding: 15px 20px;
            text-decoration: none;
            display: block;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #495057;
            font-weight: bold;
        }

        /* Main content */
        .main-content {
            margin-left: 250px;
            width: calc(100% - 250px);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .top-navbar {
            height: 60px;
            background: white;
            display: flex;
            align-items: center;
            padding: 0 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            flex-shrink: 0;
        }

        .top-navbar .form-control {
            flex: 1;
        }

        .content-area {
            flex-grow: 1;
            padding: 20px;
            overflow-y: auto;
        }
    </style>
</head>

<body>
    <?php $current_page = basename($_SERVER['PHP_SELF']); ?>

    <!-- Sidebar -->
    <div class="sidebar">
        <div>
            <div class="logo">MyShop</div>
            <a href="home.php" class="<?= $current_page == 'home.php' ? 'active' : '' ?>"><i class="bi bi-house"></i> Home</a>
            <a href="add_item.php" class="<?= $current_page == 'add_item.php' ? 'active' : '' ?>"><i class="bi bi-plus-circle"></i> Add Items</a>
            <a href="history.php" class="<?= $current_page == 'history.php' ? 'active' : '' ?>"><i class="bi bi-clock-history"></i> History</a>
            <a href="profile.php" class="<?= $current_page == 'profile.php' ? 'active' : '' ?>"><i class="bi bi-person"></i> Profile</a>
        </div>
        <div class="mb-3">
            <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </div>

    <!-- Main content -->
    <div class="main-content">
        <div class="top-navbar">
            <form method="GET" action="home.php" class="d-flex w-100">
                <input type="text" name="q" class="form-control" placeholder="Search..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                <button type="submit" class="btn btn-primary ms-2">Search</button>
            </form>
        </div>
        <div class="content-area">
            <?php include $content; ?>
        </div>
    </div>
</body>

</html>