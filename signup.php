<?php
restrictAuth(false);

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['create_account'])) {
        $fullname = $_POST['fullname'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirm = $_POST['confirm'];
        $role = $_POST['role'];

        if (empty(trim($fullname))) {
            $error = "Please enter your full name.";
        } elseif (empty(trim($email))) {
            $error = "Email address is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address.";
        } elseif (empty($password)) {
            $error = "Password cannot be empty.";
        } elseif (strlen($password) < 8) {
            $error = "Password must be at least 8 characters.";
        } elseif ($password !== $confirm) {
            $error = "Passwords do not match.";
        } elseif (empty($role)) {
            $error = "Please select a role.";
        } else {
            $result = insertUser($conn, $fullname, $email, $password, $role);
            if ($result === true) {
                $success = "Account created successfully! Redirecting to signin...";
                header("refresh:2;url=?page=signin");
            } else {
                $error = $result;
            }
        }
    }
}
?>

<div class="form-card small-card">
    <h2>Create Account</h2>

    <?php include "includes/notification.php"; ?>

    <form method="POST">
        <input type="text"
            name="fullname"
            placeholder="Full Name"
            class="form-input"
            required>
        <input type="email"
            name="email"
            placeholder="Email Address"
            class="form-input"
            required>
        <input type="password"
            name="password"
            placeholder="Password"
            class="form-input"
            required>
        <input type="password"
            name="confirm"
            placeholder="Confirm Password"
            class="form-input"
            required>
        <select name="role" class="form-input" required>
            <option value="" disabled selected>Select Role</option>
            <option value="subscriber">Subscriber</option>
            <option value="author">Author</option>
            <!-- <option value="admin">Admin</option> -->
        </select>
        <button type="submit" name="create_account">Create</button>
    </form>

    <div class="form-footer-link">
        Already have an account? <a href="?page=signin">Sign In</a>
    </div>
</div>