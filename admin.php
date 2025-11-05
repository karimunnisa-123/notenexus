<?php
include('connect.php');
session_start();

// Optional: Simple admin login protection
$admin_username = "owner"; 
$admin_password = "admin123"; 

if (!isset($_SESSION['admin_logged_in'])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if ($_POST['username'] === $admin_username && $_POST['password'] === $admin_password) {
            $_SESSION['admin_logged_in'] = true;
        } else {
            $error = "Invalid admin credentials!";
        }
    }
    if (!isset($_SESSION['admin_logged_in'])) {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Admin Login</title>
            <style>
                body { font-family: Arial; text-align: center; margin-top: 100px; }
                input { padding: 8px; margin: 5px; }
                button { padding: 8px 16px; background: #2ecc71; color: white; border: none; }
            </style>
        </head>
        <body>
            <h2>NoteNexus Admin Login</h2>
            <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
            <form method="POST">
                <input type="text" name="username" placeholder="Admin Username" required><br>
                <input type="password" name="password" placeholder="Admin Password" required><br>
                <button type="submit">Login</button>
            </form>
        </body>
        </html>
        <?php
        exit();
    }
}

// Fetch all users
$users = $conn->query("SELECT id, username, email, created_at FROM users ORDER BY id DESC");

// Fetch all notes
$notes = $conn->query("SELECT * FROM notes ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - NoteNexus</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        h1 { color: #2c3e50; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 40px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
        a { color: red; text-
