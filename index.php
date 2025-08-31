<?php 
include 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");
$user_id = $_SESSION['user_id'];

$tasks = $conn->query("SELECT * FROM tasks WHERE user_id=$user_id ORDER BY deadline ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>TaskManager Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background-color: #1e1e2f; /* solid background without image */
    color: #fff;
}

.navbar-brand {
    font-weight: bold;
    font-size: 1.5rem;
}

.card {
    background: rgba(0,0,0,0.7);
    color: #fff;
    transition: transform 0.2s;
}

.card:hover {
    transform: scale(1.02);
}

.progress-bar {
    background-color: #0d6efd;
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
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Progress</a></li>
        <li class="nav-item"><a class="nav-link" href="add_task.php">+ Add Task</a></li>
        <li class="nav-item"><a class="nav-link" href="aboutus.php">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h2 class="mb-4">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h2>

  <div class="row">
    <?php while($task = $tasks->fetch_assoc()){ 
        $subs = $conn->query("SELECT * FROM subtasks WHERE task_id=".$task['id']);
        $total = $subs->num_rows;
        $done = 0;
        while($sub = $subs->fetch_assoc()){
            if($sub['is_completed']) $done++;
        }
        $progress = $total>0 ? ($done/$total)*100 : 0;
    ?>
      <div class="col-md-4 mb-4">
        <div class="card border-<?php 
            echo $task['priority']=='High'?'danger':($task['priority']=='Medium'?'warning':'success'); ?>">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($task['title']) ?> 
              <span class="badge bg-secondary"><?= $task['status'] ?></span>
            </h5>
            <p><?= htmlspecialchars($task['description']) ?></p>
            <p>Deadline: <?= date('d M Y H:i', strtotime($task['deadline'])) ?></p>

            <?php if($total>0){ ?>
              <p>Progress: <?= round($progress) ?>%</p>
              <div class="progress mb-2">
                <div class="progress-bar" role="progressbar" style="width: <?= $progress ?>%;" aria-valuenow="<?= $progress ?>" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            <?php } ?>

            <a href="edit_task.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-info">Edit</a>
            <a href="delete_task.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
