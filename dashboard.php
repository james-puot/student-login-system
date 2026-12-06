<?php
session_start();
if(!isset($_SESSION["user_id"])){
  header("Location: login.php");
  exit();
}
echo "Welcome, " . $_SESSION["name"];
/*echo "<br><a href='students.php'>View students</a>";
echo " | <a href= 'logout.php'>Logout</a>";*/
?>