<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();
    if($user = $result->fetch_assoc()){
        if(password_verify($password,$user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: index.php");
            exit;
        } else { $error = "Incorrect password"; }
    } else { $error = "User not found"; }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - TaskManager</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background-color: #1e1e2f;
    color: #fff;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: Arial, sans-serif;
}
.container {
    width: 500px;
    max-width: 90%;
    background: rgba(0,0,0,0.85);
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 0 20px rgba(0,0,0,0.5);
}
h2 {
    margin-bottom: 30px;
    text-align: center;
    font-size: 2rem;
    color: #ffc107;
}
.form-control {
    background-color: #2a2a3d;
    color: #fff;
    border: 1px solid #555;
    height: 50px;
    font-size: 1.1rem;
}
.form-control::placeholder {
    color: #bbb;
}
.btn-primary {
    background-color: #0d6efd;
    border: none;
    font-size: 1.1rem;
    padding: 12px;
}
.btn-link {
    color: #ffc107;
    text-decoration: none;
}
.btn-link:hover {
    text-decoration: underline;
}
.alert-danger {
    background-color: #dc3545;
    border: none;
    color: #fff;
    font-size: 1rem;
}
</style>
</head>
<body>
<div class="container">
  <h2>Login</h2>
  <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
  <form method="POST">
    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
    <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>
    <a href="register.php" class="btn btn-link w-100 text-center">Don't have an account? Register</a>
  </form>
</div>
</body>
</html>
