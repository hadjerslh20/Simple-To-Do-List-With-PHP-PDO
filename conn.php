<?php
$hostname="localhost";
$db="todolist_db";
$user="root";
$password ="";
$dsn ="mysql:host=$hostname;dbname=$db;charset=UTF8";
try{
    return new PDO($dsn,$user,$password,[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
}catch(PDOException $e) {
    echo $e->getMessage();
}finally {
    $pdo=null;
}