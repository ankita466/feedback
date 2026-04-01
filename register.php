<?php
include "db.php";

if(isset($_POST['register'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "INSERT INTO users(username,password) VALUES('$user','$pass')";
    mysqli_query($conn,$sql);

    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
<h2>Register</h2>

<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button name="register">Register</button>
</form>

<a href="login.php">Already have account? Login</a>
</div>

</body>
</html>