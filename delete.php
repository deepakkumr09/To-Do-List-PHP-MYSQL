<?php
include "db.php";
$id = $_GET['id'];
$sql = "DELETE FROM list WHERE id = $id";
mysqli_query($conn, $sql);
header("Location: index.php");
?>