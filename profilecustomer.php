<?php
session_start();

if (!isset($_SESSION["customer_name"])) {
    header("Location: signincustomer.php");
    exit();
}

$name    = htmlspecialchars($_SESSION["customer_name"]);
$email   = htmlspecialchars($_SESSION["customer_email"]);
$dob     = htmlspecialchars($_SESSION["customer_dob"]);
$initial = strtoupper(mb_substr($name, 0, 1));
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LKLWRLD — My Account</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="LKLWRLD.css" />
</head>
<body class="profile-page">

  <!-- NAV -->
  <nav class="nav">
    <a href="HomeProfile.php" class="nav-logo">
      <img src="media/LKLWRLD.png" alt="LKLWRLD"
           onerror="this.style.display='none';this.nextElementSibling.style.display='inline'" />
      <span class="nav-logo-text" style="display:none">LKLWRLD</span>
    </a>
    <span></span>
    <a href="profilecustomer.php" class="nav-icon" title="My Account"
       style="font-size:16px;font-weight:600;color:rgba(255,255,255,0.7);border-color:rgba(255,255,255,0.3);">
    </a>
  </nav>

  <!-- MAIN -->
  <main class="page">

    <!-- PROFILE SECTION -->
    <section class="section">
      <h1 class="page-title">Profile</h1>

      <div class="card">
        <!-- Avatar row -->
        <div class="avatar-row">
          <div class="avatar"><?= $initial ?></div>
          <div>
            <div class="avatar-name"><?= $name ?></div>
            <div class="avatar-sub">LKLWRLD Member</div>
          </div>
        </div>

        <div class="card-header">
          <span class="card-label">Personal Information</span>
          <a href="edit-profile.php" class="edit-btn">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
              <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
              <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4Z"/>
            </svg>
            Edit
          </a>
        </div>

        <div class="field-grid">
          <div class="field">
            <span class="field-label">Full Name</span>
            <span class="field-value"><?= $name ?></span>
          </div>
          <div class="field">
            <span class="field-label">Email Address</span>
            <span class="field-value"><?= $email ?></span>
          </div>
          <div class="field">
            <span class="field-label">Date of Birth</span>
            <span class="field-value"><?= $dob ?></span>
          </div>
        </div>
      </div>

      <!-- Addresses card -->
      <div class="card">
        <div class="card-header">
          <span class="card-label">Addresses</span>
          <a href="add-address.php" class="add-btn">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5"
                 stroke-linecap="round" stroke-linejoin="round">
              <line x1="12" y1="5" x2="12" y2="19"/>
              <line x1="5"  y1="12" x2="19" y2="12"/>
            </svg>
            Add
          </a>
        </div>
        <div class="info-box">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
               stroke="currentColor" stroke-width="1.8"
               stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="8"  x2="12"    y2="12"/>
            <line x1="12" y1="16" x2="12.01" y2="16"/>
          </svg>
          No addresses added
        </div>
      </div>

      <!-- Sign Out -->
      <a href="logout.php" class="logout-btn">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
          <polyline points="16 17 21 12 16 7"/>
          <line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
        Sign Out
      </a>
    </section>

    <!-- ORDERS SECTION -->
    <section class="section">
      <h1 class="page-title">Orders</h1>
      <div class="card">
        <div class="empty-state">
          <div class="empty-icon">🛍</div>
          <h3>No orders yet</h3>
          <p>Go to the store to place an order.</p>
          <a href="Categories.html" class="empty-btn">Browse Categories</a>
        </div>
      </div>
    </section>

  </main>

</body>
</html>