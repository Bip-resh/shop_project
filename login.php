<?php
include 'db.php';
session_start();

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $user = $conn->query("SELECT * FROM users WHERE email='$email'");

    if ($user->num_rows > 0) {
        $data = $user->fetch_assoc();

        if (password_verify($password, $data['password'])) {

            // Store session
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['user_name'] = $data['full_name'];
            $_SESSION['user_email'] = $data['email'];

            header("Location: home.php");
            exit();
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "Email not found!";
    }
}
?>

<!-- ===== CSS STYLE ===== -->
<style>
    body {
        margin: 0;
        padding: 0;
        background: #ffffff ;
        font-family: 'Poppins', sans-serif;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-card {
        margin-top : 50px;
        width: 330px;
        height : 400px;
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

    .login-title {
        font-size: 24px;
        /* slightly smaller */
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

    .signup-text {
        margin-top: 18px;
        font-size: 13px;
    }

    .signup-text a {
        color: #6A11CB;
        text-decoration: none;
        font-weight: bold;
    }

</style>

<!-- ===== LOGIN PAGE (HTML structure unchanged except design) ===== -->
<div class="d-flex justify-content-center align-items-center" style="height:100vh;">
    <div class="login-card">

        <h3 class="login-title">Login</h3>

        <?php if (!empty($error)) { ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST">

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <!-- Gradient Button -->
            <button name="login" class="btn-gradient">LOGIN</button>

            <p class="signup-text">Don’t have an account?
                <a href="signup.php">Create one</a>
            </p>

        </form>
    </div>
</div>