<?php
session_start();
include "db.php";

$username=$_SESSION['username'];

$user=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE username='$username'"));
$user_id=$user['id'];

$count=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM habits WHERE user_id='$user_id'"));

$name=$_POST['habit'];
$time=$_POST['time'];

if(empty($name)){
$name="Habit ".($count+1);
}

mysqli_query($conn,"INSERT INTO habits(habit_name,user_id,habit_time)
VALUES('$name','$user_id','$time')");

header("Location:index.php");
?>