<?php
include 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$task_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$task = $conn->query("SELECT * FROM tasks WHERE id=$task_id AND user_id=$user_id")->fetch_assoc();
if(!$task){ header("Location: index.php"); exit; }

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $priority = $_POST['priority'];
    $status = $_POST['status'];
    $deadline = $_POST['deadline'];

    $stmt = $conn->prepare("UPDATE tasks SET title=?, description=?, priority=?, status=?, deadline=? WHERE id=?");
    $stmt->bind_param("sssssi",$title,$description,$priority,$status,$deadline,$task_id);
    $stmt->execute();

    $conn->query("DELETE FROM subtasks WHERE task_id=$task_id");

    if(!empty($_POST['subtasks_titles'])){
        foreach($_POST['subtasks_titles'] as $index => $sub_title){
            $sub_title = trim($sub_title);
            if($sub_title !== ""){
                $is_completed = (isset($_POST['subtasks_done'][$index])) ? 1 : 0;
                $stmt2 = $conn->prepare("INSERT INTO subtasks (task_id,title,is_completed) VALUES (?,?,?)");
                $stmt2->bind_param("ssi",$task_id,$sub_title,$is_completed);
                $stmt2->execute();
            }
        }
    }
    header("Location: index.php");
    exit;
}

$subtasks = $conn->query("SELECT * FROM subtasks WHERE task_id=$task_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Task - TaskManager</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background-color: #1e1e2f; /* solid dark background like dashboard */
    color: #fff;
    font-family: Arial, sans-serif;
    min-height: 100vh;
}

.container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 90vh;
}

.card {
    background: rgba(0,0,0,0.75);
    padding: 30px;
    border-radius: 10px;
    width: 100%;
    max-width: 600px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.5);
    color: #fff;
}

.card h2 {
    color: #f8f9fa;
    font-weight: bold;
    margin-bottom: 20px;
}

input.form-control, textarea.form-control, select.form-control {
    background: rgba(255,255,255,0.1);
    border: 1px solid #444;
    color: #fff;
}

input.form-control::placeholder, textarea.form-control::placeholder {
    color: #ccc;
}

select.form-control option {
    background: #1e1e2f;
    color: #fff;
}

input.form-control:focus, textarea.form-control:focus, select.form-control:focus {
    background: rgba(255,255,255,0.2);
    outline: none;
    box-shadow: none;
    color: #fff;
}

#subtasks .mb-2 {
    margin-bottom: 10px;
}

button.btn, a.btn {
    margin-right: 5px;
}

.form-check-label {
    color: #fff;
}
</style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2 class="text-center">Edit Task</h2>
        <form method="POST" onsubmit="return validateTask()">
            <input type="text" name="title" class="form-control mb-2" placeholder="Task Title" value="<?= htmlspecialchars($task['title']) ?>" required>
            <textarea name="description" class="form-control mb-2" placeholder="Description"><?= htmlspecialchars($task['description']) ?></textarea>
            <select name="priority" class="form-control mb-2">
                <option <?= $task['priority']=='High'?'selected':'' ?>>High</option>
                <option <?= $task['priority']=='Medium'?'selected':'' ?>>Medium</option>
                <option <?= $task['priority']=='Low'?'selected':'' ?>>Low</option>
            </select>
            <select name="status" class="form-control mb-2">
                <option <?= $task['status']=='To Do'?'selected':'' ?>>To Do</option>
                <option <?= $task['status']=='In Progress'?'selected':'' ?>>In Progress</option>
                <option <?= $task['status']=='Done'?'selected':'' ?>>Done</option>
            </select>
            <input type="datetime-local" name="deadline" class="form-control mb-2" value="<?= date('Y-m-d\TH:i', strtotime($task['deadline'])) ?>" required>

            <h5 class="mt-3">Subtasks</h5>
            <div id="subtasks">
                <?php while($sub = $subtasks->fetch_assoc()){ ?>
                    <div class="mb-2">
                        <input type="text" name="subtasks_titles[]" class="form-control mb-1" value="<?= htmlspecialchars($sub['title']) ?>">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="subtasks_done[]" value="<?= $sub['id'] ?>" <?= $sub['is_completed']?'checked':'' ?>>
                            <label class="form-check-label">Completed</label>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <button type="button" class="btn btn-secondary mb-2" onclick="addSubtask()">+ Add Subtask</button>
            <br>
            <button type="submit" class="btn btn-success">Update Task</button>
            <a href="index.php" class="btn btn-light">Cancel</a>
        </form>
    </div>
</div>

<script>
function addSubtask(){
    let div = document.createElement('div');
    div.classList.add('mb-2');
    div.innerHTML = `
        <input type="text" name="subtasks_titles[]" class="form-control mb-1" placeholder="Subtask">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="subtasks_done[]" value="">
            <label class="form-check-label">Completed</label>
        </div>
    `;
    document.getElementById('subtasks').appendChild(div);
}

function validateTask(){
    let title = document.querySelector('input[name="title"]').value.trim();
    if(title === ""){
        alert("Task title is required");
        return false;
    }
    return true;
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
