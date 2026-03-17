<?php

include "db.php";

$id=$_GET['id'];

$result=mysqli_query($conn,
"SELECT status FROM habits WHERE id=$id");

$row=mysqli_fetch_assoc($result);

$new_status=$row['status']?0:1;

mysqli_query($conn,
"UPDATE habits SET status=$new_status WHERE id=$id");

header("Location:index.php");

?>