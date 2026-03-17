<?php
session_start();
include "db.php";

if(isset($_POST['login'])){
$email=$_POST['email'];
$password=md5($_POST['password']);

$res=mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$password'");

if(mysqli_num_rows($res)>0){
$row=mysqli_fetch_assoc($res);
$_SESSION['username']=$row['username'];
header("Location:index.php");
}else{
echo "<script>alert('Invalid Login')</script>";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body class="split">

<div class="left">
<h1>📊 Habit Tracker</h1>
<p>Track habits. Build consistency. Improve your life.</p>

<ul>
<li>✔ Daily habit tracking</li>
<li>✔ Time reminders</li>
<li>✔ Progress insights</li>
</ul>
</div>

<div class="right">
<div class="card">

<h2>Login</h2>

<form method="POST">
<input type="email" name="email" placeholder="Email">
<input type="password" name="password" placeholder="Password">
<button name="login">Login</button>
</form>

<p>New user? <a href="register.php">Create Account</a></p>

</div>
</div>

</body>
</html>