<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Home</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="homepage.css">
</head>
<body>

<header class="top">
    <h2>My CRUD Project</h2>
    <a href="logout.php">Logout</a>
</header>

<section class="hero">
    <h1>Welcome, <?php echo $_SESSION['username']; ?></h1>
    <p>
        This application allows you to manage records efficiently using  
        Create, Read, Update and Delete operations.
    </p>

    <div class="actions">
        <a href="add.php">➕ Add New Data</a>
        <a href="view.php">📄 View Records</a>
    </div>
</section>

<section class="info">
    <div>
        <h3>Simple</h3>
        <p>User-friendly interface designed for beginners.</p>
    </div>
</section>

<footer>
    <p>© 2025 CRUD Application</p>
</footer>

</body>
</html>