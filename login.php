<?php
session_start();
include("connect.php");

if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit();
}

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email == "" || $password == "") {
        echo "<script>alert('All fields are required');</script>";
    } else {

        // Use prepared statement (more secure)
        $stmt = $conn->prepare("SELECT * FROM user WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {

            $row = $result->fetch_assoc();

            if (password_verify($password, $row['password'])) {

                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['email'] = $row['email'];

                header("Location: home.php");
                exit();

            } else {
                echo "<script>alert('Incorrect password');</script>";
            }

        } else {
            echo "<script>alert('User not found');</script>";
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Loginpage</title>
  <link rel="stylesheet" href="all.css">
</head>
<body>
  
<div class="container">
  <div class="left">
    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
  </div>

  <div class="right">
    <h2>Login</h2>
    <p>Please enter your details</p>

    <form method="POST" action="">
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password">

    <button type="submit" name="login">Login</button>
</form>

    <div class="link">
      Dont have an account?
      <a href="signup.php">Sign up</a>
    </div>
  </div>
</div>
</body>
</html>