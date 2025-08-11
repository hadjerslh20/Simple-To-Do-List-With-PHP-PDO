<?php
$pdo = require "conn.php";

$id = (int) $_GET['id'];
$sql = "DELETE  FROM tasks WHERE id = :id";
$statement = $pdo->prepare($sql);
$statement->execute([":id"=> $id]);

$pdo->exec("SET @count = 0");
$pdo->exec("UPDATE tasks SET id = @count:=@count+1 ORDER BY id");
$pdo->exec("ALTER TABLE tasks AUTO_INCREMENT = 1");
header("Location: index.php");
exit;