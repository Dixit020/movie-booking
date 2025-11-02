<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Booking</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('m1.jpg')  center center/cover;
            margin: 0;
            padding: 0;
            text-align: center;
            color: white;
        }
        .navbar {
            background: black;
            padding: 15px;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: inline-block;
        }
        .container {
            text-align: center;
            color: white;
            margin-top: 100px;
            background: rgba(0, 0, 0, 0.5);
            padding: 20px;
            border-radius: 10px;
            width: 50%;
            margin-left: auto;
            margin-right: auto;
        }
        .marquee-container {
            max-width: 100%;
            overflow: hidden;
            white-space: nowrap;
            margin: 20px 0;
        }
        .marquee-container img {
            width: 300px;
            height: auto;
            margin: 0 10px;
            border-radius: 10px;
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

<div class="marquee-container">
    <marquee behavior="scroll" direction="left" scrollamount="20">
        <img src="m01.jpg" alt="Slide 1">
        <img src="m02.jpg" alt="Slide 2">
        <img src="m03.jpg" alt="Slide 3">
    </marquee>
</div>

<div class="container">
    <h1>WELCOME TO BOOK SHOW</h1>
    <p>Book your favorite movies easily!</p>
</div>

</body>
</html>
