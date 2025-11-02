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
        
  </style>      
</head>
<body>

</body>
</html>
<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Please <a href='login.php'>login</a> to book a movie.");
}

if (isset($_GET['movie_id'])) {
    $user_id = $_SESSION['user_id'];
    $movie_id = $_GET['movie_id'];

    $conn->query("INSERT INTO bookings (user_id, movie_id) VALUES ($user_id, $movie_id)");
    echo "Booking successful! <a href='bookings.php'>View Bookings</a>";
}
?>
