<?php
include 'connect.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  echo "<script>alert('Login Successful!'); window.location.href='notenexus_app.html';</script>";
} else {
  echo "<script>alert('Invalid username or password!'); window.location.href='login.html';</script>";
}

$conn->close();
?>
