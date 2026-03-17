<?php
include "db.php";

if(isset($_POST['register'])){
$username=$_POST['username'];
$email=$_POST['email'];
$password=md5($_POST['password']);

mysqli_query($conn,"INSERT INTO users(username,email,password)
VALUES('$username','$email','$password')");

header("Location:login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body class="split">

<div class="left">
<h1>🚀 Get Started</h1>
<p>Create powerful habits that shape your future.</p>

<ul>
<li>✔ Stay productive</li>
<li>✔ Build discipline</li>
<li>✔ Achieve goals</li>
</ul>
</div>

<div class="right">
<div class="card">

<h2>Create Account</h2>

<form method="POST">
<input type="text" name="username" placeholder="Name">
<input type="email" name="email" placeholder="Email">
<input type="password" name="password" placeholder="Password">
<button name="register">Register</button>
</form>

<p>Already have account? <a href="login.php">Login</a></p>

</div>
</div>

</body>
</html>