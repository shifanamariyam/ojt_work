<?php
session_start();
include "connect.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['add'])){
    $username  = $_POST['username'];
    $email = $_POST['email'];

    mysqli_query($conn,
        "INSERT INTO user(username,email) VALUES('$username','$email')"
    );

    header("Location: view.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Data</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="homepage.css">

</head>
<body>

<header class="top">
    <h2>My CRUD Project</h2>
    <a href="home.php">Home</a>
</header>

<section class="hero">
    <h1>Add New Data</h1>
    <p>Fill the form below to add a new record</p>
</section>

<section class="hero">
    <form method="POST">
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <button name="add">Add Data</button>
    </form>
</section>

<footer>
    <p>© 2025 CRUD Application</p>
</footer>

</body>
</html>