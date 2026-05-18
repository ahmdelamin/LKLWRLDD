<?php
session_start();

if (isset($_SESSION["customer_name"])) {
    header("Location: profilecustomer.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST["name"];
    $email = $_POST["email"];
    $pass  = $_POST["password"];
    $dob   = $_POST["dob"];

    $conn = mysqli_connect("localhost", "root", "", "lklwrld");
    if (!$conn) { echo "Failed connection"; die(); }

    $stmt = "INSERT INTO `customer`(`Customer_Name`, `Email`, `customer_password`, `Date_of_Birth`)
             VALUES ('$name', '$email', '$pass', '$dob')";

    $result = mysqli_query($conn, $stmt);

    if ($result) {
        $_SESSION["customer_name"]  = $name;
        $_SESSION["customer_email"] = $email;
        $_SESSION["customer_dob"]   = $dob;
        header("Location: homeprofile.php");
        exit();
    } else {
        $error = "Email already exists or something went wrong.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Sign Up</title>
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
      <form class="form" action="homeprofile.php" method="post">
        <h1>Sign Up</h1>

        <?php if (!empty($error)): ?>
          <p class="form-error"><?= $error ?></p>
        <?php endif; ?>

        <div class="inputbox">
          <input type="text" name="name" placeholder="Full Name" required>
          <i class='bx bxs-user'></i>
        </div>

        <div class="inputbox">
          <input type="email" name="email" placeholder="Email" required>
          <i class='bx bxs-envelope'></i>
        </div>

        <div class="inputbox">
          <input type="password" name="password" placeholder="Password" required>
          <i class='bx bxs-lock-alt'></i>
        </div>

        <div class="inputbox">
          <input type="date" name="dob" placeholder="Date of Birth" required>
          <i class='bx bxs-calendar'></i>
        </div>

        <button type="submit" class="subbtn">Sign Up</button>

        <div class="signup">
          <p>Already have an account? <a href="signincustomer.php">Sign in</a></p>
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