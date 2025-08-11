<?php
$pdo = require 'conn.php';

$id =(int) $_GET['id'];

$sql ="UPDATE tasks SET status= 1- status WHERE id = :id";
$statement = $pdo->prepare($sql);
$statement->execute([':id' => $id]);
header('Location: index.php');
exit;