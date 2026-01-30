<?php
restrictAuth(true);

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['update_password'])) {
        $current_pass = $_POST['current_password'];
        $new_pass = $_POST['new_password'];
        $confirm_pass = $_POST['confirm_password'];
        $user_id = $_SESSION['user_id'];

        if ($new_pass !== $confirm_pass) {
            $error = "New passwords do not match.";
        } elseif (strlen($new_pass) < 8) {
            $error = "Password must be at least 8 characters long.";
        } else {
            $result = updatePassword($conn, $current_pass, $new_pass, $user_id);
            if ($result === true) {
                $success = "Password updated successfully!";
                header("refresh:2;url=./");
            } else {
                $error = $result;
            }
        }
    }
}
?>

<div class="form-card small-card">
    <h2>Change Password</h2>

    <?php include "includes/notification.php"; ?>

    <form method="POST">
        <input type="password"
            name="current_password"
            placeholder="Current Password"
            class="form-input"
            required>
        <input type="password"
            name="new_password"
            placeholder="New Password"
            class="form-input"
            required>
        <input type="password"
            name="confirm_password"
            placeholder="Confirm Password"
            class="form-input"
            required>
        <button type="submit" name="update_password">Update</button>
    </form>
</div>