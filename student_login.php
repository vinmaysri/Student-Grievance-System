<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
session_start();

if(isset($_POST['login']))
{

if($_POST['user']=="student" && $_POST['pass']=="123")
{
$_SESSION['student']=true;

header("Location: student_dashboard.php");
exit();
}

else
{
echo "<p>Invalid Login</p>";
}

}
?>

<link rel="stylesheet" href="style.css">

<div class="container">

<h2>Student Login</h2>

<form method="post">

<input type="text" name="user" placeholder="Username">

<input type="password" name="pass" placeholder="Password">

<button type="submit" name="login">Login</button>

</form>

</div>