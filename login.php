<?php
session_start();
include "db.php";
$message = "";
if (isset($_POST["login"])){
  $email = trim($_POST["email"]);
  $password = trim($_POST["password"]);
  if ($email === "" || $password === ""){
    $message = "Please fill all the details";  
  } else{
    $sql = "SELECT id, name, password FROM student WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
     $db_password = "";
    mysqli_stmt_bind_result($stmt, $id, $name, $db_password);
    if (mysqli_stmt_fetch($stmt)){
      if (password_verify($password, $db_password)){
        $_SESSION["user_id"] = $id;
        $_SESSION["name"] = $name;
        header("Location: dashboard.php");
        exit();
       
      } else{
        $message = "Incorrect password";
      }
    } else{
        $message = "Email not correct";
    } 
    mysqli_stmt_close($stmt);
  }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <form action="" method="POST">
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password">
    <button type="submit" name="login">Login</button>
  </form>
  <p><?php echo $message; ?></p>
</body>
</html>