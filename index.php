<?php
include 'includes/header.php';

// If user is already logged in, redirect to dashboard
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<h2>Welcome to Sessions Demo</h2>
<p>Please <a href="login.php">login</a> to continue.</p>

<?php include 'includes/footer.php'; ?>
