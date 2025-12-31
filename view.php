<?php
session_start();
include "connect.php";
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
$data = mysqli_query($conn,"SELECT * FROM user ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Records</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="homepage.css">
</head>
<body>

<header class="top">
    <h2>My CRUD Project</h2>
    <a href="home.php">Home</a>
</header>

<section class="hero">
    <h1>View Records</h1>
    <p>All stored data is listed below</p>
</section>

<section class="info">
<?php if(mysqli_num_rows($data)>0){
    while($row=mysqli_fetch_assoc($data)){ ?>
    <div>
        <h3><?php echo $row['username']; ?></h3>
        <p><?php echo $row['email']; ?></p>
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete.php?id=<?php echo $row['id']; ?>"
           onclick="return confirm('Delete this record?')">Delete</a>
    </div>
<?php }} else { ?>
    <p style="grid-column:1/-1;text-align:center;">No records found</p>
<?php } ?>
</section>

<footer>
    <p>© 2025 CRUD Application</p>
</footer>

</body>
</html>
