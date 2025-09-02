<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="isi/style.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Rubik:wght@400;500;600;700&family=Shadows+Into+Light&display=swap"
    rel="stylesheet" />
</head>

<body>

  <header>
    <nav class="navbar">
      <div class="logo">
        <h1>
          <a href="index.php">ThreeFlavors Harmony</a>
        </h1>
      </div>
      <div class="signup-button"><a href="signup.php">Sign Up</a></div>
    </nav>
  </header>

  <section class="main">
    <div class="wrapper">
      <form action="login.php" method="POST">
        <h1>Login</h1>

        <div class="input-box">
          <input type="text" placeholder="Username / Email" name="user" required autocomplete="username">
          <i class='bx bxs-user'></i>
        </div>

        <div class="input-box">
          <input type="password" placeholder="Password" name="pass" required autocomplete="current-password">
          <i class='bx bxs-lock-alt'></i>
        </div>

        <div class="checkbox">
          <input type="checkbox" name="rememberMe">
          <label>Remember Me</label>
        </div>

        <button type="submit" class="btn" value="login" name="submit">Login</button>

        <?php
        session_start();

        if (isset($_POST['user'])) {
          $con = mysqli_connect("localhost", "root", "", "resto");
          $username = $_POST['user'];
          $password = md5($_POST['pass']);

          if ($username === "admin" && $password === md5("admin")) {
            // If the username is "admin" and the password is correct, set the session and redirect to index_admin.php.
            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = $username;

            if (isset($_POST['rememberMe'])) {
              // Set a cookie to remember the user.
              setcookie('rememberedUser', $username, time() + 30 * 24 * 60 * 60, '/');
            }

            header('Location: index_admin.php');
            exit;
          }

          $q = "SELECT * FROM user WHERE username='$username' AND password='$password'";
          $hasil = mysqli_query($con, $q);

          if (mysqli_num_rows($hasil) > 0) {
            // Set the session variable to mark the user as logged in.
            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = $username;

            if (isset($_POST['rememberMe'])) {
              // Set a cookie to remember the user.
              setcookie('rememberedUser', $username, time() + 30 * 24 * 60 * 60, '/');
            }

            header('Location: index_user.php');
            exit;
          } else {
            echo "<p class='incorrect'>Incorrect Username / Password</p>";
          }
        }
        ?>




    </div>
  </section>

</body>

</html>