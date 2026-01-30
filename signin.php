<?php
restrictAuth(false);

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['login_account'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        if (empty(trim($email))) {
            $error = "Email address is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address.";
        } elseif (empty($password)) {
            $error = "Password cannot be empty.";
        } elseif (strlen($password) < 8) {
            $error = "Password must be at least 8 characters.";
        } else {
            $user = getUser($conn, $email, $password);
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                $success = "Login successful! Redirecting...";
                header("refresh:2;url=./");
            } else {
                $error = "Invalid login credentials.";
            }
        }
    }
}
?>

<div class="form-card small-card">
    <h2>Sign In</h2>

    <?php include "includes/notification.php"; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email Address" class="form-input" required>
        <input type="password" name="password" placeholder="Password" class="form-input" required>
        <button type="submit" name="login_account">Log In</button>
    </form>

    <div class="form-footer-link">
        New here? <a href="?page=signup">Create an account</a>
    </div>
</div>