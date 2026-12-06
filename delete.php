<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])){
  header("Location: login.php");
  exit();
}
if (isset($_GET["id"])){
  $id = $_GET["id"];

  $sql ="DELETE FROM student WHERE id = ?";
  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, "i", $id);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);

}
header("Location: student.php");
exit();

?>