<?php
session_start();
include "connect.php";
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

if(isset($_POST['update'])){
    $username  = $_POST['username'];
    $email = $_POST['email'];

    mysqli_query($conn,
        "UPDATE user SET username='$username', email='$email' WHERE id=$id"
    );
    header("Location: view.php");
}

$row = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM user WHERE id=$id")
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="homepage.css">
<style>

</style>
</head>
<body>

<header class="top">
    <h2>My CRUD Project</h2>
    <a href="view.php">Back</a>
</header>

<section class="hero">
    <h1>Edit Record</h1>
</section>

<section class="hero">
<form method="POST">
    <input type="text" name="username" value="<?php echo $row['username']; ?>" required>
    <input type="email" name="email" value="<?php echo $row['email']; ?>" required>
    <button name="update">Update</button>
</form>
</section>

<footer>
    <p>© 2025 CRUD Application</p>
</footer>

</body>
</html>