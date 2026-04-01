<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$success = "";

if(isset($_POST['feedback'])){

    $msg = $_POST['message'];
    $user = $_SESSION['user'];

    // rating fix (no error if not selected)
    $rating = isset($_POST['rating']) ? $_POST['rating'] : 0;

    $stmt = $conn->prepare("INSERT INTO feedback(username,message,rating) VALUES(?,?,?)");
    $stmt->bind_param("ssi", $user, $msg, $rating);

    if($stmt->execute()){
        $success = "✅ Feedback submitted successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">

<style>
body{
    font-family: Arial;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color:white;
}

/* Card */
.card{
    width:350px;
    margin:100px auto;
    padding:25px;
    border-radius:15px;
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(10px);
    text-align:center;
}

/* Textarea */
textarea{
    width:90%;
    height:80px;
    border-radius:5px;
    padding:10px;
}

/* Button */
button{
    margin-top:10px;
    padding:10px 20px;
    background:#4CAF50;
    border:none;
    color:white;
    border-radius:5px;
    cursor:pointer;
}

/* Links */
a{
    display:inline-block;
    margin-top:15px;
    padding:10px 20px;
    background:#ff9800;
    color:white;
    border-radius:5px;
    text-decoration:none;
}

/* Rating */
.rating{
    margin:10px 0;
}
</style>

</head>

<body>

<div class="card">

<h2>Welcome, <?php echo $_SESSION['user']; ?> 👋</h2>

<h3>Submit Feedback</h3>

<?php if($success != ""){ ?>
<p><?php echo $success; ?></p>
<?php } ?>

<form method="POST">

<!-- ⭐ Rating -->
<div class="rating">
    <input type="radio" name="rating" value="5"> 5 ⭐
    <input type="radio" name="rating" value="4"> 4 ⭐
    <input type="radio" name="rating" value="3"> 3 ⭐
    <input type="radio" name="rating" value="2"> 2 ⭐
    <input type="radio" name="rating" value="1"> 1 ⭐
</div>

<!-- Message -->
<textarea name="message" placeholder="Enter your feedback..." required></textarea><br>

<button name="feedback">Submit</button>

</form>

<!-- View Feedback -->
<a href="view_feedback.php">📋 View Feedback</a>

<!-- Logout -->
<a href="logout.php" style="background:red;">🚪 Logout</a>

</div>

</body>
</html>