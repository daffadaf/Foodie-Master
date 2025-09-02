<?php
$con = mysqli_connect("localhost", "root", "", "resto");
if (isset($_POST['user'])) {
  $q = "INSERT INTO user (first_name, last_name, username, password, date, gender)
      VALUES (
        '" . $_POST['first_name'] . "',
        '" . $_POST['last_name'] . "',
        '" . $_POST['user'] . "',
        '" . md5($_POST['pass']) . "',
        '" . $_POST['selected_date'] . "',
        '" . $_POST['gender'] . "'
      )";

  $simpan = mysqli_query($con, $q);

  if ($simpan) {
    echo '<script>alert("Register successful. You will be redirected to the login page.");</script>';
    echo '<script>window.location.href = "login.php";</script>';
  } else {
    echo "<p class='incorrect'>Please use a unique username / Failed to register</p>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up</title>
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
      <div class="signup-button"><a href="login.php">Login</a></div>
    </nav>
  </header>

  <section class="main">
    <div class="wrapper">
      <form action="signup.php" method="POST">
        <h1>Sign Up</h1>

        <div class="name">
          <input type="text" placeholder="First name" name="first_name" required>
          <i class='bx bxs-user'></i>
        </div>

        <div class="name">
          <input type="text" placeholder="Last name" name="last_name" required>
          <i class='bx bxs-user'></i>
        </div>

        <div class="input-box">
          <input type="text" placeholder="Username / Email" name="user" required>
          <i class='bx bxs-user'></i>
        </div>

        <div class="input-box">
          <input type="password" placeholder="Password" name="pass" required>
          <i class='bx bxs-lock-alt'></i>
        </div>

        <div class="date">
          <div>Date of birth</div>
          <input type="date" id="dob" name="dob" required>
        </div>


        <div class="gender">
          <select name="gender">
            <option value="" disabled selected>Select your gender</option>
            <option name="male" value="male">Male</option>
            <option name="female" value="female">Female</option>
          </select>
        </div>

        <button type="submit" class="btn" value="login" name="submit">Sign Up</button>

    </div>
  </section>


  <script src="script.js"></script>
</body>

</html>