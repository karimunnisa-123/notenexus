<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Welcome to NoteNexus</title>
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION['username']; ?> 🎉</h2>
    <p>This is your NoteNexus dashboard.</p>
</body>
</html>
