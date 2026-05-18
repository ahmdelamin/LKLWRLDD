<?php
session_start();

if (!isset($_SESSION["manager_name"])) {
    header("Location: signinmanager.php");
    exit();
}

$name    = htmlspecialchars($_SESSION["manager_name"]);
$email   = htmlspecialchars($_SESSION["manager_email"]);
$phone   = htmlspecialchars($_SESSION["manager_phone"]);
$reg     = htmlspecialchars($_SESSION["manager_reg"]);
$initial = strtoupper(mb_substr($name, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <title>Dashboard — LKLWRLD</title>
  <link rel="stylesheet" href="LKLWRLD.css"/>
</head>
<body>

  <!-- TOP BAR -->
  <div class="dash-topbar">
    <img src="media/LKLWRLD.png" alt="LKLWRLD"/>
    <a href="logoutmanager.php" class="dash-logout">
      <i class="fa-solid fa-right-from-bracket"></i> Sign out
    </a>
  </div>

  <div class="dash-wrap">

    <!-- Profile card -->
    <div class="profile-card">
      <div class="profile-avatar"><?= $initial ?></div>
      <div class="profile-info">
        <div class="profile-name"><?= $name ?></div>
        <div class="profile-meta">
          <span><i class="fa-solid fa-envelope"></i><?= $email ?></span>
          <span><i class="fa-solid fa-phone"></i><?= $phone ?></span>
          <span><i class="fa-solid fa-file-contract"></i><?= $reg ?></span>
        </div>
      </div>
      <a href="EditProfile.html" class="profile-edit-btn">
        <i class="fa-solid fa-pen"></i> Edit Profile
      </a>
    </div>

    <!-- Action cards -->
    <div class="dash-label">WHAT WOULD YOU LIKE TO DO?</div>
    <div class="dash-cards">

      <a href="brandadd.html" class="dash-card">
        <div class="dash-card-icon"><i class="fa-solid fa-plus"></i></div>
        <div class="dash-card-title">Add Brand</div>
        <div class="dash-card-desc">Register a new brand in the LKLWRLD showroom.</div>
        <div class="dash-card-arrow">Get started →</div>
      </a>

      <a href="brandedit.html" class="dash-card">
        <div class="dash-card-icon"><i class="fa-solid fa-pen-to-square"></i></div>
        <div class="dash-card-title">Edit Brand</div>
        <div class="dash-card-desc">Update your brand name, logo, description, or category.</div>
        <div class="dash-card-arrow">Edit now →</div>
      </a>

      <a href="productadd.php" class="dash-card">
        <div class="dash-card-icon"><i class="fa-solid fa-shirt"></i></div>
        <div class="dash-card-title">Add Product</div>
        <div class="dash-card-desc">Add a new product to your brand's showroom listing.</div>
        <div class="dash-card-arrow">Add product →</div>
      </a>

    </div>
  </div>

</body>
</html>