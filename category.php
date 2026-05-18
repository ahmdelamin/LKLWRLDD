<?php
$conn = mysqli_connect("localhost", "root", "", "lklwrld");
if (!$conn) { die("Database connection failed."); }

$valid_cats = ["Streetwear","Summer Wear","Sport Wear","Old Money","Accessories","Footwear","Other"];
$raw = trim($_GET["cat"] ?? "");
$category = "";
foreach ($valid_cats as $c) {
    if (strtolower($c) === strtolower($raw)) { $category = $c; break; }
}
if ($category === "") { header("Location: HomePage.html"); exit(); }

$cat_escaped = mysqli_real_escape_string($conn, $category);
$res = mysqli_query($conn,
    "SELECT Product_ID, Product_name, Product_Price
     FROM product
     WHERE Product_category = '$cat_escaped'
     ORDER BY Product_ID DESC"
);
$products = [];
if ($res) { while ($row = mysqli_fetch_assoc($res)) { $products[] = $row; } }
mysqli_close($conn);

function getProductImage($id) {
    $files = glob("uploads/products/product_{$id}.*");
    return !empty($files) ? $files[0] : "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <title><?php echo htmlspecialchars($category); ?> — LKLWRLD</title>
  <link rel="stylesheet" href="LKLWRLD.css"/>
  <style>
    .cat-hero { padding: 60px 40px 20px; text-align: center; }
    .cat-hero h1 { font-size: clamp(28px,5vw,52px); font-weight:800; letter-spacing:.12em; text-transform:uppercase; margin:0 0 8px; }
    .cat-hero p  { color:#888; font-size:13px; letter-spacing:.08em; margin:0; }
    .cat-divider { width:60px; height:2px; background:#111; margin:20px auto 40px; }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(240px,1fr));
      gap: 30px;
      padding: 0 40px 80px;
      max-width: 1400px;
      margin: 0 auto;
    }
    .product-card { text-decoration:none; color:inherit; display:block; }
    .product-card:hover .pc-img img { transform:scale(1.04); }
    .pc-img { width:100%; aspect-ratio:3/4; overflow:hidden; background:#f5f5f5; }
    .pc-img img { width:100%; height:100%; object-fit:cover; transition:transform .45s ease; }
    .pc-no-img { width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:#ccc; font-size:42px; }
    .pc-info { padding:12px 4px 0; }
    .pc-name  { font-size:13px; font-weight:600; letter-spacing:.04em; text-transform:uppercase; margin:0 0 4px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .pc-price { font-size:13px; color:#555; margin:0; }
    .cat-empty { text-align:center; padding:100px 20px; color:#aaa; }
    .cat-empty i { font-size:48px; margin-bottom:16px; display:block; }
  </style>
</head>
<body>

<div class="Header">
  <img class="LOGO" src="media/LKLWRLD.png" />

  <div class="Header-buttons">
    <a href="Homeprofile.php">Home</a>
    <a href="AboutUs.html">About Us</a>
    <a href="Category.html">Shop</a>
    <a href="profilecustomer.php">profile</a>
  </div>
</div>

  <div class="cat-hero">
    <h1><?php echo htmlspecialchars($category); ?></h1>
    <p><?php echo count($products); ?> ITEM<?php echo count($products) !== 1 ? "S" : ""; ?></p>
    <div class="cat-divider"></div>
  </div>

  <?php if (empty($products)): ?>
    <div class="cat-empty">
      <i class="fa-regular fa-image"></i>
      <p>NO PRODUCTS IN THIS CATEGORY YET.</p>
    </div>
  <?php else: ?>
    <div class="product-grid">
      <?php foreach ($products as $p):
        $img = getProductImage($p["Product_ID"]); ?>
        <a class="product-card" href="product.php?id=<?php echo (int)$p["Product_ID"]; ?>">
          <div class="pc-img">
            <?php if ($img): ?>
              <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($p["Product_name"]); ?>"/>
            <?php else: ?>
              <div class="pc-no-img"><i class="fa-regular fa-image"></i></div>
            <?php endif; ?>
          </div>
          <div class="pc-info">
            <p class="pc-name"><?php echo htmlspecialchars($p["Product_name"]); ?></p>
            <p class="pc-price"><?php echo number_format((float)$p["Product_Price"], 0); ?> EGP</p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="footer">
    <div class="footer-images">
      <a href="#"><img src="media/x.png"/></a>
      <a href="https://www.instagram.com/herencia2025.co?igsh=amx2bnRsNHRuOWNo"><img src="media/IG.png"/></a>
      <a href="#"><img src="media/facebook.jpg"/></a>
    </div>
  </div>
  <div class="copyright">copyright © 2025 all rights reserved for LKLWRLD SUD.EGY</div>

  <script src="LKLWRLD.js"></script>
</body>
</html>