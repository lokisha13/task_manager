<?php
include 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $priority = $_POST['priority'];
    $status = $_POST['status'];
    $deadline = $_POST['deadline'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO tasks (user_id,title,description,priority,status,deadline) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("isssss",$user_id,$title,$description,$priority,$status,$deadline);
    if($stmt->execute()){
        $task_id = $stmt->insert_id;
        if(!empty($_POST['subtasks'])){
            foreach($_POST['subtasks'] as $sub){
                $sub_title = trim($sub);
                if($sub_title !== ""){
                    $stmt2 = $conn->prepare("INSERT INTO subtasks (task_id,title) VALUES (?,?)");
                    $stmt2->bind_param("is",$task_id,$sub_title);
                    $stmt2->execute();
                }
            }
        }
        header("Location: index.php");
        exit;
    } else { $error="Task not saved!"; }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Task - TaskManager</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background-color: #1e1e2f; /* solid dark background */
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
    color: #fff;
    border-radius: 10px;
    padding: 30px;
    width: 100%;
    max-width: 600px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.5);
}

.card h2 {
    color: #f8f9fa; /* bright header */
    font-weight: bold;
}

.card img {
    max-width: 100%;
    border-radius: 10px;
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
    background: #1e1e2f; /* makes options visible */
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
</style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2 class="mb-4 text-center">Add Task</h2>
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST" onsubmit="return validateTask()">
            <input type="text" name="title" class="form-control mb-2" placeholder="Task Title" required>
            <textarea name="description" class="form-control mb-2" placeholder="Description"></textarea>
            <select name="priority" class="form-control mb-2">
                <option>High</option>
                <option>Medium</option>
                <option>Low</option>
            </select>
            <select name="status" class="form-control mb-2">
                <option>To Do</option>
                <option>In Progress</option>
                <option>Done</option>
            </select>
            <input type="datetime-local" name="deadline" class="form-control mb-2" required>

            <div id="subtasks"></div>
            <button type="button" class="btn btn-secondary mb-2" onclick="addSubtask()">+ Add Subtask</button>

            <div class="text-center mt-3">
                <button type="submit" class="btn btn-success">Save Task</button>
                <a href="index.php" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
function addSubtask(){
    let div = document.createElement('div');
    div.classList.add('mb-2');
    div.innerHTML = '<input type="text" name="subtasks[]" class="form-control" placeholder="Subtask">';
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
