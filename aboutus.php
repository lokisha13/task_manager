<?php
include 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us - TaskManager</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background-color: #1e1e2f; /* solid dark background */
    color: #fff;
    font-family: Arial, sans-serif;
}

/* Navbar */
.navbar-brand {
    font-weight: bold;
    font-size: 1.5rem;
}

/* Card styling */
.card {
    background: rgba(0,0,0,0.75); /* semi-transparent for readability */
    color: #fff;
    border-radius: 10px;
    padding: 30px;
    margin-top: 50px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.5);
}

/* Footer styling */
footer {
    margin-top: 50px;
    padding: 20px 0;
    text-align: center;
    background-color: rgba(0,0,0,0.8);
}
</style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">TaskManager</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="add_task.php">+ Add Task</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 100px);">
    <div class="card col-lg-8 col-md-10 col-12 text-center">
        <h2>About TaskManager</h2>
        <p>TaskManager is a simple and efficient web application designed to help you organize, manage, and track your tasks and subtasks effectively. With features like priority setting, progress tracking, and deadline reminders, TaskManager ensures you stay on top of your work and personal projects.</p>
        <p>Our mission is to provide a clean, user-friendly interface that allows you to focus on what really matters: completing your tasks and achieving your goals. TaskManager is built using PHP, MySQL, and Bootstrap to give you a fast and responsive experience across devices.</p>
        <p>We hope TaskManager helps you become more productive and organized in your daily life!</p>
    </div>
</div>

<footer>
    &copy; <?= date('Y') ?> TaskManager. All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
