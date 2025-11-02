<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Booking</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('m1.jpg') center center/cover;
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
        .movie {
            background: white;
            color: black;
            padding: 15px;
            margin: 15px auto;
            width: 80%;
            max-width: 400px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .movie h3 {
            margin: 10px 0;
        }
        .movie p {
            font-size: 18px;
            color: #28a745;
        }
        .movie a {
            display: inline-block;
            padding: 10px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
        }
        .movie a:hover {
            background: #218838;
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



</body>
</html>

<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Please <a href='login.php'>login</a> to view movies.");
}

$result = $conn->query("SELECT * FROM movies");

echo "<div class='container'><h2>Available Movies</h2>";
while ($row = $result->fetch_assoc()) {
    echo "<div class='movie'>
            <h3>{$row['title']}</h3>
            <p>\${$row['price']}</p>
            <a href='book.php?movie_id={$row['id']}'>Book Now</a>
          </div>";
}
echo "</div>";
?>
