<?php
session_start();

if (isset($_SESSION["manager_name"])) {
    header("Location: managerdashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name   = $_POST["manager_name"];
    $email  = $_POST["manager_email"];
    $pass   = $_POST["manager_pass"];
    $phone  = $_POST["manager_phone"];
    $regnum = $_POST["commercial_reg"];

    $conn = mysqli_connect("localhost", "root", "", "lklwrld");
    if (!$conn) { echo "Failed connection"; die(); }

    $stmt = "INSERT INTO `brand_manager`(`Manager_Name`, `Email`, `Manager_Passowrd`, `PhoneNumber`, `Commercial`)
             VALUES ('$name', '$email', '$pass', '$phone', '$regnum')";

    $result = mysqli_query($conn, $stmt);

    if ($result) {
        $_SESSION["manager_name"]  = $name;
        $_SESSION["manager_email"] = $email;
        $_SESSION["manager_phone"] = $phone;
        $_SESSION["manager_reg"]   = $regnum;
        header("Location: managerdashboard.php");
        exit();
    } else {
        $error = "Registration failed. Email or name may already exist.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register as Brand Manager</title>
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
      <h1>Register</h1>

      <?php if (!empty($error)): ?>
        <p class="form-error"><?= $error ?></p>
      <?php endif; ?>

      <form action="signupmanager.php" method="post" onsubmit="return checkPasswords()">

        <div class="inputbox">
          <input type="text" name="manager_name" placeholder="Full Name" required>
          <i class='bx bxs-user'></i>
        </div>

        <div class="inputbox">
          <input type="email" name="manager_email" placeholder="Email" required>
          <i class='bx bxs-envelope'></i>
        </div>

        <div class="inputbox">
          <input type="password" name="manager_pass" id="pass" placeholder="Password" required>
          <i class='bx bxs-lock-alt'></i>
        </div>

        <div class="inputbox">
          <input type="password" id="confirm_pass" placeholder="Confirm Password" required>
          <i class='bx bxs-lock'></i>
        </div>

        <div class="inputbox">
          <input type="tel" name="manager_phone" placeholder="Phone Number" required>
          <i class='bx bxs-phone'></i>
        </div>

        <div class="inputbox">
          <input type="text" name="commercial_reg" placeholder="Commercial Registration Number" required>
          <i class='bx bx-building'></i>
        </div>

        <p id="pass-error" class="form-error" style="display:none;">
          Passwords do not match.
        </p>

        <button type="submit" class="subbtn">Create Account</button>

        <div class="signup">
          <p>Already have an account? <a href="signinmanager.php">Sign in</a></p>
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
  <script>
    function checkPasswords() {
      var pass    = document.getElementById("pass").value;
      var confirm = document.getElementById("confirm_pass").value;
      var error   = document.getElementById("pass-error");
      if (pass !== confirm) {
        error.style.display = "block";
        return false;
      }
      error.style.display = "none";
      return true;
    }
  </script>

</body>
</html>