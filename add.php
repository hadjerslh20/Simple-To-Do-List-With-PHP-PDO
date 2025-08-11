<?php 
$pdo=require "conn.php";
$task = $_GET['task'];
if (!empty($task)) {
    $sql="INSERT INTO tasks (title) 
    VALUES (:title)";
    $statement = $pdo->prepare($sql);
    $statement->execute([':title'=>$task]);
}
header("Location:index.php");
exit;