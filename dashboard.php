<?php
include 'includes/header.php';

// Redirect to login if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<h2>Dashboard</h2>
<p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</p>
<p><a href="logout.php">Logout</a></p>

<?php include 'includes/footer.php'; ?>
