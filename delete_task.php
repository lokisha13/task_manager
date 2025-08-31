<?php
include 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$task_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Delete task and subtasks (ON DELETE CASCADE ensures subtasks deletion)
$conn->query("DELETE FROM tasks WHERE id=$task_id AND user_id=$user_id");

header("Location: index.php");
exit;
?>
