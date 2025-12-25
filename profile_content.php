<?php
$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();
?>

<div class="card p-4 shadow-sm">
    <h3>My Profile</h3>
    <hr>

    <p><strong>Name:</strong> <?php echo $user['full_name']; ?></p>
    <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
    <p><strong>Joined:</strong> <?php echo $user['created_at']; ?></p>
    
</div>