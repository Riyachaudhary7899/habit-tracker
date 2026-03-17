<?php
include "db.php";

$id = $_GET['id'];

$row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT status FROM habits WHERE id=$id"));

$new = $row['status'] ? 0 : 1;

mysqli_query($conn,"UPDATE habits SET status=$new WHERE id=$id");

header("Location:index.php");
?>