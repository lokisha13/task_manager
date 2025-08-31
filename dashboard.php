<?php
include 'config.php';  // config.php already calls session_start()

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch tasks
$tasks = $conn->query("SELECT * FROM tasks WHERE user_id=$user_id ORDER BY deadline ASC");

$completed_tasks_count = 0;
$tasks_data = [];

while($task = $tasks->fetch_assoc()){
    $subs = $conn->query("SELECT * FROM subtasks WHERE task_id=".$task['id']);
    $total_subs = $subs->num_rows;
    $done_subs = 0;
    $subtasks = [];
    while($sub = $subs->fetch_assoc()){
        if($sub['is_completed']) $done_subs++;
        $subtasks[] = [
            'title' => $sub['title'],
            'completed' => (int)$sub['is_completed']
        ];
    }
    $progress = $total_subs > 0 ? ($done_subs/$total_subs)*100 : 0;
    if($total_subs > 0 && $done_subs == $total_subs) $completed_tasks_count++;

    $tasks_data[] = [
        'id' => $task['id'],
        'title' => $task['title'],
        'status' => $task['status'],
        'priority' => $task['priority'],
        'deadline' => $task['deadline'],
        'progress' => $progress,
        'subtasks' => $subtasks
    ];
}

$js_tasks_subtasks = [];
foreach($tasks_data as $task){
    $js_tasks_subtasks[$task['id']] = $task['subtasks'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Task Dashboard - TaskManager</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body {
    background-color: #1e1e2f; /* dark background like index.php */
    color: #fff;
    font-family: Arial, sans-serif;
    min-height: 100vh;
}

h2, h4 {
    color: #f8f9fa;
}

a.btn, button.btn {
    margin-right: 5px;
}

.card {
    background: rgba(0,0,0,0.75);
    color: #fff;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.5);
    transition: 0.2s;
}

.card:hover {
    cursor: pointer;
    transform: scale(1.02);
}

.progress-bar {
    background-color: #198754;
}

#pieContainer {
    max-width: 400px;
    height: 300px;
    margin: auto;
}

.alert {
    text-align: center;
}

.navbar-brand {
    font-weight: bold;
    font-size: 1.5rem;
}

.navbar-dark .navbar-nav .nav-link {
    color: #f8f9fa;
}

.navbar-dark .navbar-nav .nav-link:hover {
    color: #ffc107;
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
        <li class="nav-item"><a class="nav-link" href="aboutus.php">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <h2>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h2>

    <?php if($completed_tasks_count >= 5){ ?>
        <div class="alert alert-success mt-3">
            🎉 Congratulations! You completed <?= $completed_tasks_count ?> tasks and earned a badge!
        </div>
    <?php } ?>

    <div class="mb-5 text-center">
        <h4>Subtask Completion</h4>
        <div id="pieContainer">
            <canvas id="taskChart"></canvas>
        </div>
    </div>

    <div class="row">
        <?php foreach($tasks_data as $task){ ?>
            <div class="col-md-4 mb-3">
                <div class="card border-<?php 
                    echo $task['priority']=='High'?'danger':($task['priority']=='Medium'?'warning':'success'); ?>"
                    data-task-id="<?= $task['id'] ?>" onclick="showTaskChart(this)">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($task['title']) ?> 
                            <span class="badge bg-secondary"><?= $task['status'] ?></span>
                        </h5>
                        <p>Deadline: <?= date('d M Y H:i', strtotime($task['deadline'])) ?></p>

                        <?php if($task['progress'] > 0){ ?>
                            <p>Progress: <?= round($task['progress']) ?>%</p>
                            <div class="progress mb-2">
                                <div class="progress-bar" role="progressbar" style="width: <?= $task['progress'] ?>%;"></div>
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

<script>
// JS for pie chart
var tasksSubtasks = <?= json_encode($js_tasks_subtasks) ?>;

var ctx = document.getElementById('taskChart').getContext('2d');
var taskChart = new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Incomplete', 'Completed'],
        datasets: [{
            data: [0, 0],
            backgroundColor: ['#ffc107', '#198754'],
            borderColor: '#fff',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: { position: 'bottom' },
            title: { display: true, text: 'Subtask Completion', color: '#fff' }
        }
    }
});

function showTaskChart(card){
    var taskId = card.getAttribute('data-task-id');
    var subtasks = tasksSubtasks[taskId] || [];
    var completed = subtasks.filter(s => s.completed == 1).length;
    var incomplete = subtasks.length - completed;

    taskChart.data.datasets[0].data = [incomplete, completed];
    taskChart.update();
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
