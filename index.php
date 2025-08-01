<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>To Do List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>To Do List</h1><br>

    <!-- Form to add task -->
    <form method="POST" action="add.php">
        <input type="text" name="task" placeholder="Enter your task" required>
        <button id="addBtn">Add</button>
    </form>

    <!-- Task List Display -->
    <div class="task-list">
        <?php
        include "db.php";
        $sql = "SELECT * FROM list ORDER BY id DESC";
        $result = mysqli_query($conn, $sql);
        $count = 1;

        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<div class='task'>";
                echo $count . ". " . htmlspecialchars($row['Task']);
                echo " <a href='delete.php?id=" . $row['id'] . "' class='delBtn'>Delete</a>";
                echo "</div>";
                $count++;
            }
        } else {
            echo "<p>No tasks found.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>
