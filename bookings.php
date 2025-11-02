<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('p1.jpg') center center/cover;
            margin: 0;
            padding: 0;
            text-align: center;
            color: white;
        }
        .navbar {
            width: 100%;
            background: black;
            padding: 15px;
            text-align: center;
            position: fixed;
            top: 0;
            left: 0;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: inline-block;
        }
        .container {
            margin-top: 80px;
            padding: 20px;
        }
  </style>      
</head>
<body>
<div class="navbar">
    <a href="index.php">Home</a>
    <a href="movies.php">Movies</a>
    <a href="register.php">Register</a>
    <a href="login.php">Login</a>
</div>
<h1> bookings</h1>
</body>
</html>


<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Please <a href='login.php'>login</a> to view bookings.");
}

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT movies.title FROM bookings 
JOIN movies ON bookings.movie_id = movies.id WHERE bookings.user_id = $user_id");

echo "<h2>Your Bookings</h2>";
while ($row = $result->fetch_assoc()) {
    echo "<p>{$row['title']}</p>";
}
?>
