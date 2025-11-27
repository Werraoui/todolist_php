<?php
$connexion = new mysqli("localhost","root","","todolist");
if ($connexion->connect_error)
{
    die("connexion failed ".$connexion->connect_error);
}
if (isset($_POST["addtask"]))
{
    $task = $_POST["Task"];
    //add the task to the data base
    $connexion -> query("INSERT INTO tasks(Task) VALUES ('$task')");

    //after insertion of the task in the data base we have to redirect the user to the header page
    header("Location: index.php");
}
if (isset($_GET["delete"]))
{
    $id = $_GET["delete"];
    $connexion ->query("DELETE FROM tasks WHERE id = '$id'");
    header("Location: index.php");
}
if (isset($_GET["complete"]))
{
    $id = $_GET["complete"];
    $connexion ->query("UPDATE  tasks SET Status='Completed' WHERE id = '$id'");
    header("Location: index.php");
}

//showing the data in the task list
$result = $connexion->query("SELECT * FROM tasks ORDER BY id DESC");
//now we have all the data in result variable we are going to show it using html
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>to do list</title>
    <!-- Cute rounded fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <div class="container">
        <h1>My ToDo List </h1>
        <form action="index.php" method="post">
            <input type="text" name="Task" id="Enter new task:">
            <button type="submit" name="addtask">Add Task</button>
        </form>
        <ul>
            <?php while ($row = $result->fetch_assoc()): ?>
                <li class="<?php echo $row["Status"]; ?>"> 
                    <strong><?php echo $row["Task"]; ?></strong>
                    <div class="actions">
                        <a href="index.php?complete=<?php echo $row['id'];?>">Complete</a>
                        <a href="index.php?delete=<?php echo $row['id'];?>">Delete</a>

                    </div>
                </li>
            
            <?php endwhile ?>
        </ul>
    </div>
    
</body>
</html>