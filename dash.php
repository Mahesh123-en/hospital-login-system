<?php session_start(); if (!isset($_SESSION['hospital'])) header("Location: index.html"); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Hospital Dashboard</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h2>Welcome, <?= $_SESSION['hospital']; ?></h2>
  <button onclick="location.href='register.php'">Register</button>
  <button onclick="location.href='search.php'">Search</button>
</body>
</html>
