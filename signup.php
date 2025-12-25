<?php
include 'db.php';
session_start();

$error = "";

if (isset($_POST['signup'])) {

    // Get form data
    $name  = $_POST['full_name'];
    $email = $_POST['email'];
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // 🔹 Check if email already exists
    $check_email = $conn->query("SELECT id FROM users WHERE email = '$email'");

    if ($check_email->num_rows > 0) {
        // Email already exists
        $error = "Email already exists! Please login.";
    } else {

        // 🔹 Insert new user
        $insert_user = $conn->query("
            INSERT INTO users (full_name, email, password)
            VALUES ('$name', '$email', '$pass')
        ");

        if ($insert_user) {
            // 🔹 Redirect to login page
            header("Location: login.php");
            exit();
        } else {
            $error = "Something went wrong. Please try again!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Signup - MyShop</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .signup-card {
            width: 330px;
            padding: 30px 28px;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            text-align: center;
            animation: fadeIn .6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .signup-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        label {
            float: left;
            margin-bottom: 5px;
            font-weight: 500;
            color: #444;
            font-size: 14px;
        }

        .form-control {
            border: none;
            border-bottom: 1px solid #ccc;
            border-radius: 0;
            padding: 8px;
            margin-bottom: 18px;
            font-size: 14px;
            width: 100%;
        }

        .form-control:focus {
            border-bottom: 2px solid #6A11CB;
            outline: none;
        }

        .btn-gradient {
            width: 100%;
            border: none;
            padding: 12px;
            border-radius: 25px;
            font-size: 15px;
            color: white;
            cursor: pointer;
            font-weight: bold;
            background: linear-gradient(90deg, #2575FC, #6A11CB);
            transition: 0.3s;
        }

        .btn-gradient:hover {
            opacity: 0.9;
        }

        .login-text {
            margin-top: 18px;
            font-size: 13px;
        }

        .login-text a {
            color: #6A11CB;
            text-decoration: none;
            font-weight: bold;
        }

        .error-msg {
            background: #ffe1e1;
            color: #b30000;
            padding: 8px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 12px;
        }
    </style>
</head>

<body>

    <div class="signup-card">

        <h3 class="signup-title">Create Account</h3>

        <?php if (!empty($error)) { ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST">

            <label>Full Name</label>
            <input type="text" name="full_name" class="form-control" required>

            <label>Email</label>
            <input type="email" name="email" class="form-control" required>

            <label>Password</label>
            <input type="password" name="password" class="form-control" required>

            <button type="submit" name="signup" class="btn-gradient">
                SIGN UP
            </button>

            <p class="login-text">
                Already have an account?
                <a href="login.php">Login</a>
            </p>
        </form>

    </div>

</body>

</html>