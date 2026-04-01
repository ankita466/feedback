<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$result = mysqli_query($conn,"SELECT * FROM feedback ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Feedback</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="overlay">

<h2>📋 All Feedback</h2>
<a href="dashboard.php">⬅ Back</a>

<div class="feedback-container">

<?php
while($row = mysqli_fetch_assoc($result)){
    echo "<div class='feedback-card'>";
    echo "<h3>".$row['username']."</h3>";
    echo "<p>".$row['message']."</p>";
    echo "<a class='delete-btn' href='delete.php?id=".$row['id']."'>Delete</a>";
    echo "</div>";
}
?>

</div>

</div>

</body>
</html>