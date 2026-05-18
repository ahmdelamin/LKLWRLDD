<?php
// ── DB Connection ─────────────────────────────────────────────────────────────
$conn = mysqli_connect("localhost", "root", "", "lklwrld");
if (!$conn) { die("Database connection failed."); }

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($id <= 0) { header("Location: HomePage.html"); exit(); }

$res = mysqli_query($conn, "SELECT * FROM product WHERE Product_ID = '$id' LIMIT 1");
if (!$res || mysqli_num_rows($res) === 0) { header("Location: HomePage.html"); exit(); }

$p = mysqli_fetch_assoc($res);
mysqli_close($conn);

// ── Safely read every column with both capitalisation fallbacks ───────────────
$name     = htmlspecialchars($p["Product_Name"]        ?? $p["Product_name"]        ?? "Unknown Product");
$category = htmlspecialchars($p["Product_category"]    ?? "");
$desc     = nl2br(htmlspecialchars($p["Product_Description"] ?? $p["Product_description"] ?? ""));
$price    = number_format((float)($p["Product_Price"]  ?? 0), 0);
$stock    = (int)($p["Stock_Quantity"]                 ?? 0);

// Sizes — try both casings, then split the comma string into an array
$sizeRaw  = $p["Product_Size"] ?? $p["product_size"] ?? $p["Product_size"] ?? "";
$sizes    = !empty(trim($sizeRaw)) ? array_map("trim", explode(",", $sizeRaw)) : [];

// ── Image path (Windows-safe glob) ────────────────────────────────────────────
$img   = "";
$files = glob(__DIR__ . "/uploads/products/product_{$id}.*");
if (!empty($files)) {
    $img = "uploads/products/" . basename(str_replace("\\", "/", $files[0]));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <title><?php echo $name; ?> — LKLWRLD</title>
  <link rel="stylesheet" href="LKLWRLD.css"/>
  <style>
    .breadcrumb-bar { padding:18px 40px; font-size:11px; letter-spacing:.08em; color:#999; text-transform:uppercase; }
    .breadcrumb-bar a { color:#999; text-decoration:none; }
    .breadcrumb-bar a:hover { color:#111; }
    .breadcrumb-bar span { margin:0 6px; }

    .stock-badge { display:inline-block; font-size:11px; font-weight:600; letter-spacing:.08em; padding:4px 10px; border-radius:2px; margin-bottom:16px; text-transform:uppercase; }
    .in-stock  { background:#e8f5e9; color:#2e7d32; }
    .low-stock { background:#fff3e0; color:#e65100; }
    .out-stock { background:#fce4ec; color:#c62828; }

    /* Size buttons */
    .size-buttons { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:16px; }
    .size-btn {
      padding: 8px 16px;
      border: 1.5px solid #ddd;
      border-radius: 4px;
      background: #fff;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      cursor: pointer;
      transition: all 0.15s ease;
    }
    .size-btn:hover   { border-color:#111; color:#111; }
    .size-btn.selected { background:#111; color:#fff; border-color:#111; }

    .no-main-img { width:100%; aspect-ratio:3/4; background:#f5f5f5; display:flex; align-items:center; justify-content:center; color:#ddd; font-size:72px; }
  </style>
</head>
<body>

  <!-- Cart Sidebar -->
  <div class="cart" id="cartModal">
    <h2>Your Cart</h2>
    <div id="cart-items"></div>
    <h3 id="cart-total">Total: 0 EGP</h3>
    <div class="cart-btn-container">
      <button class="browsemore" onclick="closeCart()">Continue Shopping</button>
      <a href="checkout.html" class="browsemore">Checkout</a>
    </div>
  </div>

  <!-- Cart Icon -->
  <span id="cart" onclick="openCart()">Cart <span id="cart-count">0</span></span>

  <!-- Header -->
  <div class="Header">
    <img class="LOGO" src="media/LKLWRLD.png" alt="LKLWRLD"/>
    <div class="Header-buttons">
      <a href="Homeprofile.php">Home</a>
      <a href="AboutUs.html">About Us</a>
      <a href="category.html">Categories</a>
      <a href="profilecustomer.php">profile</a>
    </div>
  </div>

  <!-- Breadcrumb -->
  <div class="breadcrumb-bar">
    <a href="Homeprofile.php">Home</a>
    <span>/</span>
    <a href="category.php?cat=<?php echo urlencode($p["Product_category"] ?? ""); ?>">
      <?php echo $category; ?>
    </a>
    <span>/</span>
    <?php echo $name; ?>
  </div>

  <!-- Product Section -->
  <div class="product-page">

    <!-- Image -->
    <div class="product-images">
      <div class="main-image">
        <?php if ($img): ?>
          <img src="<?php echo htmlspecialchars($img); ?>" id="mainImg" alt="<?php echo $name; ?>"/>
        <?php else: ?>
          <div class="no-main-img"><i class="fa-regular fa-image"></i></div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Info -->
    <div class="product-info">

      <p class="product-brand"><?php echo $category; ?></p>
      <h1 class="product-title"><?php echo $name; ?></h1>
      <p class="product-price"><?php echo $price; ?> EGP</p>

      <!-- Stock badge -->
      <?php if ($stock === 0): ?>
        <span class="stock-badge out-stock">Out of Stock</span>
      <?php elseif ($stock <= 5): ?>
        <span class="stock-badge low-stock">Only <?php echo $stock; ?> left</span>
      <?php else: ?>
        <span class="stock-badge in-stock">In Stock</span>
      <?php endif; ?>

      <!-- Sizes -->
      <?php if (!empty($sizes)): ?>
        <p class="product-label">Size</p>
        <div class="size-buttons">
          <?php foreach ($sizes as $s): ?>
            <button class="size-btn" onclick="selectSize(this)">
              <?php echo htmlspecialchars($s); ?>
            </button>
          <?php endforeach; ?>
        </div>
        <p class="size-help">Help about your size</p>
      <?php endif; ?>

      <!-- Description -->
      <p class="Description"><?php echo $desc; ?></p>

      <!-- Add to Cart -->
      <?php if ($stock > 0): ?>
        <button class="add-to-cart-btn" onclick="handleAddToCart()">Add to Cart</button>
      <?php else: ?>
        <button class="add-to-cart-btn" disabled style="opacity:.5; cursor:not-allowed;">Out of Stock</button>
      <?php endif; ?>

    </div>
  </div>

  <!-- Footer -->
  <div class="footer">
    <div class="footer-images">
      <a href="#"><img src="media/x.png" alt="X"/></a>
      <a href="https://www.instagram.com/herencia2025.co?igsh=amx2bnRsNHRuOWNo">
        <img src="media/IG.png" alt="Instagram"/>
      </a>
      <a href="#"><img src="media/facebook.jpg" alt="Facebook"/></a>
    </div>
  </div>
  <div class="copyright">copyright © 2025 all rights reserved for LKLWRLD SUD.EGY</div>

  <script src="LKLWRLD.js"></script>
  <script>
    const productCategory = <?php echo json_encode($category); ?>;
    const productName     = <?php echo json_encode($name); ?>;
    const productImg      = <?php echo json_encode($img); ?>;
    const productPrice    = <?php echo (float)($p["Product_Price"] ?? 0); ?>;

    function selectSize(el) {
      document.querySelectorAll(".size-btn").forEach(b => b.classList.remove("selected"));
      el.classList.add("selected");
    }

    function handleAddToCart() {
      addToCart(productCategory, productName, productImg, productPrice);
    }
  </script>

</body>
</html>