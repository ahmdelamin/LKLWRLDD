<?php
session_start();

if (isset($_SESSION["customer_name"])) {
    header("Location: profilecustomer.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $pass  = $_POST["password"];

    $conn = mysqli_connect("localhost", "root", "", "lklwrld");
    if (!$conn) { echo "Failed connection"; die(); }

    $stmt   = "SELECT * FROM `customer` WHERE `Email` = '$email'";
    $result = mysqli_query($conn, $stmt);
    $row    = mysqli_fetch_assoc($result);

    if ($row && $row["customer_password"] == $pass) {
        $_SESSION["customer_name"]  = $row["Customer_Name"];
        $_SESSION["customer_email"] = $row["Email"];
        $_SESSION["customer_dob"]   = $row["Date_of_Birth"];
        header("Location: homeprofile.php");
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Sign in</title>
  <link rel="stylesheet" href="LKLWRLD.css" />
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <div class="Header">
    <img class="LOGO" src="media/LKLWRLD.png" />
    <div class="Header-buttons">
      <a href="Homepage.php">Home</a>
      <a href="AboutUs.html">About Us</a>
      <a href="Category.html">Shop</a>
      <a href="signincustomer.php">sign in</a>
    </div>
  </div>

  <div class="form-section">
    <div class="wrapper">
      <form class="form" action="signincustomer.php" method="post">
        <h1>Login</h1>

        <?php if (!empty($error)): ?>
          <p class="form-error"><?= $error ?></p>
        <?php endif; ?>

        <div class="inputbox">
          <input type="email" name="email" placeholder="Email" required>
          <i class='bx bxs-envelope'></i>
        </div>

        <div class="inputbox">
          <input type="password" name="password" placeholder="Password" required>
          <i class='bx bxs-lock-alt'></i>
        </div>

        <div class="rememberme">
          <label><input type="checkbox">Remember Me</label>
          <a href="#">Forget Password?</a>
        </div>

        <button type="submit" class="subbtn">Login</button>

        <a href="signinmanager.php" class="bm-signin-btn">
          <i class='bx bx-shield-quarter'></i>
          Sign in as Brand Manager
        </a>

        <div class="signup">
          <p>Don't have an account? <a href="signupcustomer.php">Sign up</a></p>
        </div>

      </form>
    </div>
  </div>

  <div class="footer">
    <div class="footer-images">
      <a href="#"><img src="media/x.png" /></a>
      <a href="https://www.instagram.com/herencia2025.co?igsh=amx2bnRsNHRuOWNo"><img src="media/IG.png" /></a>
      <a href="#"><img src="media/facebook.jpg" /></a>
    </div>
  </div>
  <div class="copyright">
    copyright © 2025 all rights reserved for LKLWRLD SUD.EGY
  </div>

  <script src="LKLWRLD.js"></script>
</body>
</html>