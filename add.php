<?php
include "db.php";
$task = $_POST['task'];
$sql = "INSERT INTO list (task) VALUES ('$task')";
mysqli_query($conn, $sql);
header("Location: index.php");
?>
