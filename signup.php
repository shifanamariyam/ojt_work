<?php
include "connect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email    = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (empty($username) || empty($email) || empty($password)) {
        $message = "All fields are required!";
    } else {

        // 🔍 Check if user already exists
        $check_sql = "SELECT id FROM user WHERE email = '$email' OR username = '$username'";
        $result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($result) > 0) {
            $message = "Username or Email already exists!";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $sql = "INSERT INTO user (username, email, password)
                    VALUES ('$username', '$email', '$hashed_password')";

            if (mysqli_query($conn, $sql)) {
                $message = "Account created successfully!";
                      header("Location: login.php");
                exit();
            } else {
                $message = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Signup</title>
  <link rel="stylesheet" href="all.css">
</head>
<body>

<div class="container">
  <div class="left">
    <img src="https://cdn-icons-png.flaticon.com/512/942/942748.png">
  </div>

  <div class="right">
    <h2>Create Account</h2>
    <p>Sign up to get started</p>

    <?php if ($message != ""): ?>
        <p style="color:red;"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="text" name="username" placeholder="Username">
      <input type="email" name="email" placeholder="Email">
      <input type="password" name="password" placeholder="Password">

      <button type="submit">Sign Up</button>
    </form>

    <div class="link">
      Already have an account?
      <a href="login.php">Login</a>
    </div>
  </div>
</div>

</body>
</html>
