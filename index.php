<?php
session_start();
include "db.php";

if(!isset($_SESSION['username'])){
header("Location:login.php");
exit();
}

$username=$_SESSION['username'];

/* get user */
$user=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE username='$username'"));
$user_id=$user['id'];

/* get habits */
$res=mysqli_query($conn,"SELECT * FROM habits WHERE user_id='$user_id'");

$total=mysqli_num_rows($res);

/* count completed */
$completed=0;
$temp=mysqli_query($conn,"SELECT * FROM habits WHERE user_id='$user_id'");
while($r=mysqli_fetch_assoc($temp)){
if($r['status']==1){
$completed++;
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Habit Tracker</title>
<link rel="stylesheet" href="./style.css">
</head>

<body class="dashboard">

<div class="container">

<div class="header">
<h2>Welcome <?php echo $username; ?> 👋</h2>

<div>
<button onclick="toggleDark()">🌙</button>
<a class="logout" href="logout.php">Logout</a>
</div>
</div>

<!-- CARDS -->
<div class="cards">
<div class="card-box">Total: <?php echo $total; ?></div>
<div class="card-box">Done: <?php echo $completed; ?></div>
<div class="card-box">Pending: <?php echo $total-$completed; ?></div>
</div>

<!-- ADD HABIT -->
<form action="add_habit.php" method="POST" class="row">

<input type="text" name="habit" placeholder="Enter new habit" class="input-habit">

<div class="time-picker">

<select name="hour">
<option value="">HH</option>
<?php for($i=1;$i<=12;$i++){ ?>
<option value="<?php echo $i; ?>"><?php echo $i; ?></option>
<?php } ?>
</select>

<select name="minute">
<option value="">MM</option>
<?php for($i=0;$i<60;$i++){ ?>
<option value="<?php echo str_pad($i,2,"0",STR_PAD_LEFT); ?>">
<?php echo str_pad($i,2,"0",STR_PAD_LEFT); ?>
</option>
<?php } ?>
</select>

<select name="ampm">
<option value="AM">AM</option>
<option value="PM">PM</option>
</select>

</div>

<button>Add</button>

</form>

<!-- TABLE -->
<table>
<tr>
<th>#</th>
<th>Habit</th>
<th>Time</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php $i=1; while($row=mysqli_fetch_assoc($res)){ ?>

<tr>
<td><?php echo $i++; ?></td>

<td><?php echo $row['habit_name']; ?></td>

<td>
<?php 
if(isset($row['habit_time']) && $row['habit_time']){
echo date("h:i A", strtotime($row['habit_time']));
}else{
echo "-";
}
?>
</td>

<td>
<?php echo $row['status'] ? "✅ Done" : "⏳ Pending"; ?>
</td>

<td class="action">
<a class="toggle" href="toggle.php?id=<?php echo $row['id']; ?>">Toggle</a>
<a class="delete" href="delete_habit.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>

</tr>

<?php } ?>

</table>

<!-- PROGRESS -->
<div class="progress">
<div style="width:<?php echo ($total>0?($completed/$total)*100:0); ?>%"></div>
</div>

</div>

<script src="script.js"></script>

</body>
</html>