<?php
include 'includes/header.php';

// Hardcoded user credentials (for demo purposes)
$valid_username = "admin";
$valid_password = "password123";

$error = "";

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Validate credentials
    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['username'] = $username; // Store username in session
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<h2>Login</h2>

<?php if ($error) { echo "<p class='error'>$error</p>"; } ?>

<form method="POST" action="">
    <label>Username:</label>
    <input type="text" name="username" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <input type="submit" value="Login">
</form>

<?php include 'includes/footer.php'; ?>
