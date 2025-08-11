<?php
    $pdo =require 'conn.php';
    $sql = "SELECT * FROM tasks";
    $statement = $pdo-> prepare($sql);
    $statement-> execute();
    $tasks= $statement->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?v=1">
    <title>Todolist</title>
</head>
<body>
        <form method="GET" action="add.php">
        <h1>TO-DO LIST APP</h1>
        <input type="text" name="task" placeholder="Add your task" class="one"> <br><br>
        <input type="submit" value="ADD" class="two">
    </form>
    <table class="tb">
        <thead>
            <tr>
                <th>N°</th>
                <th>Task Name</th>
                <th>Status</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($tasks as $task): ?>
                <tr>
                    <td class="task-title"><?php echo $task['id']?></td>
                    <td class="task-title"><?php echo $task['title']?></td>
                    <td class="task-title"><a href="update.php?id=<?= $task['id'] ?>"><?php echo $task['status'] ? '✅' : '❌ '; ?></a></td>
                    <td class="task-title"><a href="delete.php?id=<?= $task['id'] ?>">🗑️</a></td>
                </tr>
                <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
