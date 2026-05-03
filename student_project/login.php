<?php
include 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Login Successful!</h2>";
    echo "<a href='dashboard.php'>Go to Dashboard</a>";
} else {
    echo "<h3 style='color:red;'>Invalid Username or Password</h3>";
    echo "<a href='login.html'>Try Again</a>";
}

$conn->close();
?>