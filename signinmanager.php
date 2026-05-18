<?php
session_start();

if (isset($_SESSION["manager_name"])) {
    header("Location: managerdashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["manager_name"];
    $pass = $_POST["manager_pass"];

    $conn = mysqli_connect("localhost", "root", "", "lklwrld");
    if (!$conn) { echo "Failed connection"; die(); }

    $stmt   = "SELECT * FROM `brand_manager` WHERE `Manager_Name` = '$name'";
    $result = mysqli_query($conn, $stmt);
    $row    = mysqli_fetch_assoc($result);

    if ($row && $row["Manager_Passowrd"] == $pass) {
        $_SESSION["manager_name"]  = $row["Manager_Name"];
        $_SESSION["manager_email"] = $row["Email"];
        $_SESSION["manager_phone"] = $row["PhoneNumber"];
        $_SESSION["manager_reg"]   = $row["Commercial"];
        header("Location: managerdashboard.php");
        exit();
    } else {
        $error = "Invalid name or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login as Admin</title>
  <link rel="stylesheet" href="LKLWRLD.css" />
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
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
      <h1>Manager</h1>

      <?php if (!empty($error)): ?>
        <p class="form-error"><?= $error ?></p>
      <?php endif; ?>

      <form action="signinmanager.php" method="post">

        <div class="inputbox">
          <input type="text" name="manager_name" placeholder="Name" required>
          <i class='bx bx-shield-quarter'></i>
        </div>

        <div class="inputbox">
          <input type="password" name="manager_pass" placeholder="Password" required>
          <i class='bx bxs-lock-alt'></i>
        </div>

        <button type="submit" class="subbtn">Access Dashboard</button>

        <div class="signup">
          <p><a href="signincustomer.php">← Back to Customer Login</a></p>
          <p><a href="signupmanager.php">Register as Brand Manager</a></p>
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
    copyright &copy; 2025 all rights reserved for LKLWRLD SUD.EGY
  </div>

  <script src="LKLWRLD.js"></script>
</body>
</html>