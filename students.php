<?php
session_start();
include "db.php";
if (!isset($_SESSION["user_id"])){
  header("Location: login.php");
  exit();
}
$result = mysqli_query($conn, "SELECT id, name, email FROM student");
?>
<table border="1">
  
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Action</th>
  </tr>
    <?php while($row = mysqli_fetch_assoc($result)){
      ?>
  <tr>
    <td><?php echo $row["id"]; ?></td>
    <td><?php echo htmlspecialchars($row["name"]); ?></td>
    <td><?php echo htmlspecialchars($row["email"]); ?></td>
    <td><a href="delete.php?id=<?php echo $row["id"]; ?>">Delete</a></td>
  </tr>
  <?php } ?>
</table>