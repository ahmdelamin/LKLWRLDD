<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $conn = mysqli_connect("localhost", "root", "", "lklwrld");
    if (!$conn) { die("Database connection failed."); }

    $name     = mysqli_real_escape_string($conn, $_POST["product_name"]);
    $category = mysqli_real_escape_string($conn, $_POST["category"]);
    $desc     = mysqli_real_escape_string($conn, $_POST["product_description"]);
    $price    = mysqli_real_escape_string($conn, $_POST["product_price"]);
    $stock    = mysqli_real_escape_string($conn, $_POST["stock_quantity"]);

    // el sizes
    $sizes = "";
    if (!empty($_POST["sizes"]) && is_array($_POST["sizes"])) {
        $sizes = mysqli_real_escape_string($conn, implode(",", $_POST["sizes"]));
    }

    $sql = "INSERT INTO product
            (Product_Name, Product_category, Product_description, Product_Price, Stock_Quantity, Product_Size)
            VALUES ('$name','$category','$desc','$price','$stock','$sizes')";

    if (!mysqli_query($conn, $sql)) {
        mysqli_close($conn);
        header("Location: productadd.php?error=1");
        exit();
    }

    $id = mysqli_insert_id($conn);
    mysqli_close($conn);

    // el sowar
    $upload_dir = "uploads/products/";
    if (!is_dir($upload_dir)) { mkdir($upload_dir, 0755, true); }

    $allowed = ["image/jpeg", "image/png", "image/webp", "image/gif"];
    $tmp     = $_FILES["image"]["tmp_name"] ?? "";
    $err     = $_FILES["image"]["error"]    ?? 1;

    if ($tmp && $err === UPLOAD_ERR_OK && in_array(mime_content_type($tmp), $allowed)) {
        $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        move_uploaded_file($tmp, $upload_dir . "product_{$id}." . $ext);
    }

    header("Location: product.php?id=" . $id);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <title>Add Product — LKLWRLD</title>
  <link rel="stylesheet" href="LKLWRLD.css"/>
  <style>

   
    .ap-sizes {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .ap-size-chip {
      cursor: pointer;
      user-select: none;
    }

    /* Hide the real checkbox — the span is what's visible */
    .ap-size-chip input[type="checkbox"] {
      display: none;
    }

    .ap-size-chip span {
      display: inline-block;
      padding: 8px 16px;
      border: 1.5px solid #ddd;
      border-radius: 4px;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      color: #555;
      background: #fff;
      transition: all 0.15s ease;
    }

    .ap-size-chip span:hover {
      border-color: #111;
      color: #111;
    }

    
    .ap-size-chip input[type="checkbox"]:checked + span {
      background: #111;
      color: #fff;
      border-color: #111;
    }

    .ap-img-slot {
      position: relative;
      width: 180px;
      height: 220px;
      border: 2px dashed #ddd;
      border-radius: 6px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 8px;
      cursor: pointer;
      overflow: hidden;
      transition: border-color .2s;
    }
    .ap-img-slot:hover { border-color: #111; }
    .ap-img-slot input[type="file"] {
      position: absolute;
      inset: 0;
      opacity: 0;
      cursor: pointer;
      z-index: 2;
    }
    .ap-img-slot i    { font-size: 28px; color: #bbb; pointer-events: none; }
    .ap-img-slot span { font-size: 11px; color: #aaa; letter-spacing: .06em; text-transform: uppercase; pointer-events: none; }

    .slot-preview {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: none;
      z-index: 1;
    }
    .slot-preview.visible { display: block; }

    .ap-slot-remove {
      position: absolute;
      top: 6px;
      right: 6px;
      z-index: 3;
      background: #fff;
      border: none;
      border-radius: 50%;
      width: 26px;
      height: 26px;
      display: none;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 1px 4px rgba(0,0,0,.15);
    }
    .ap-slot-remove.visible { display: flex; }

    .error-banner {
      background: #fce4ec;
      color: #c62828;
      border-left: 4px solid #c62828;
      padding: 14px 20px;
      margin-bottom: 24px;
      font-size: 13px;
      letter-spacing: .04em;
      border-radius: 4px;
    }
  </style>
</head>
<body>

  <!-- TOP BAR -->
  <div class="co-topbar">
    <img class="co-logo" src="media/LKLWRLD.png" alt="LKLWRLD"/>
    <a href="ManagerDash.html" class="bm-exit-link">
      <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
    </a>
  </div>
  <div class="co-topbar-line"></div>

  <div class="form-wrap">

    <?php if (isset($_GET["error"])): ?>
      <div class="error-banner">
        <i class="fa-solid fa-circle-exclamation"></i>
        Something went wrong while saving the product. Please try again.
      </div>
    <?php endif; ?>

    <form action="productadd.php" method="POST" enctype="multipart/form-data">

      <!-- CARD 1: Product Info -->
      <div class="form-card">
        <h3>01 — PRODUCT INFO</h3>

        <div class="field-group">
          <label class="field-label">PRODUCT NAME</label>
          <input type="text" name="product_name" class="co-input"
                 placeholder="e.g. Navy Stripe Boxy T-Shirt" required/>
        </div>

        <div class="field-group">
          <label class="field-label">CATEGORY</label>
          <div class="co-select-wrap">
            <select name="category" class="co-input" style="padding-top:0;" required>
              <option value="" disabled selected>Select a category</option>
              <option value="Streetwear">Streetwear</option>
              <option value="Summer Wear">Summer Wear</option>
              <option value="Sport Wear">Sport Wear</option>
              <option value="Old Money">Old Money</option>
              <option value="Accessories">Accessories</option>
              <option value="Footwear">Footwear</option>
              <option value="Other">Other</option>
            </select>
            <span class="co-chevron">&#8964;</span>
          </div>
        </div>

        <div class="field-group">
          <label class="field-label">DESCRIPTION</label>
          <textarea name="product_description" class="bm-textarea"
                    placeholder="Fabric, fit, sizing notes, care instructions..."
                    rows="5" required></textarea>
        </div>

        <div class="co-input-row">
          <div class="field-group">
            <label class="field-label">PRICE (EGP)</label>
            <input type="number" name="product_price" class="co-input"
                   placeholder="e.g. 950" min="0" step="0.01" required/>
          </div>
          <div class="field-group">
            <label class="field-label">STOCK QUANTITY</label>
            <input type="number" name="stock_quantity" class="co-input"
                   placeholder="e.g. 50" min="0" required/>
          </div>
        </div>
      </div>

      <!-- CARD 2: Sizes -->
      <div class="form-card">
        <h3>02 — AVAILABLE SIZES</h3>
        <p style="font-size:12px; color:#999; margin-bottom:16px;">
          Select all sizes this product comes in.
        </p>

        <div class="ap-sizes">
          <label class="ap-size-chip">
            <input type="checkbox" name="sizes[]" value="XS"/><span>XS</span>
          </label>
          <label class="ap-size-chip">
            <input type="checkbox" name="sizes[]" value="S"/><span>S</span>
          </label>
          <label class="ap-size-chip">
            <input type="checkbox" name="sizes[]" value="M"/><span>M</span>
          </label>
          <label class="ap-size-chip">
            <input type="checkbox" name="sizes[]" value="L"/><span>L</span>
          </label>
          <label class="ap-size-chip">
            <input type="checkbox" name="sizes[]" value="XL"/><span>XL</span>
          </label>
          <label class="ap-size-chip">
            <input type="checkbox" name="sizes[]" value="2XL"/><span>2XL</span>
          </label>
          <label class="ap-size-chip">
            <input type="checkbox" name="sizes[]" value="3XL"/><span>3XL</span>
          </label>
          <label class="ap-size-chip">
            <input type="checkbox" name="sizes[]" value="OS"/><span>One Size</span>
          </label>
        </div>
      </div>

      <!-- CARD 3: Product Image -->
      <div class="form-card">
        <h3>03 — PRODUCT IMAGE</h3>
        <p class="ap-upload-note">Upload the main product cover image.</p>

        <div class="ap-img-slot" id="img-slot">
          <input type="file" name="image" accept="image/*" onchange="previewImage(this)"/>
          <img class="slot-preview" id="img-preview" src="" alt=""/>
          <button type="button" class="ap-slot-remove" id="img-remove" onclick="removeImage()">
            <i class="fa-solid fa-xmark"></i>
          </button>
          <i class="fa-solid fa-image" id="img-icon"></i>
          <span id="img-label">Upload Image</span>
        </div>
      </div>

      <!-- BUTTONS -->
      <div class="btn-row">
        <button type="submit" class="btn-save">PUBLISH PRODUCT</button>
        <a href="ManagerDash.html" class="btn-cancel">Cancel</a>
      </div>

    </form>

    <!-- WHAT HAPPENS NEXT -->
    <div class="bm-steps">
      <p class="bm-steps-label">WHAT HAPPENS NEXT</p>
      <div class="bm-steps-row">
        <div class="bm-step">
          <span class="bm-step-num">01</span>
          <span class="bm-step-text">Product saved to database</span>
        </div>
        <span class="bm-step-arrow">→</span>
        <div class="bm-step">
          <span class="bm-step-num">02</span>
          <span class="bm-step-text">Appears in the brand showroom</span>
        </div>
        <span class="bm-step-arrow">→</span>
        <div class="bm-step">
          <span class="bm-step-num">03</span>
          <span class="bm-step-text">Customers can add it to cart</span>
        </div>
      </div>
    </div>

  </div>

  <script>
    function previewImage(input) {
      if (!input.files || !input.files[0]) return;
      const reader = new FileReader();
      reader.onload = function(e) {
        document.getElementById("img-preview").src = e.target.result;
        document.getElementById("img-preview").classList.add("visible");
        document.getElementById("img-remove").classList.add("visible");
        document.getElementById("img-icon").style.display  = "none";
        document.getElementById("img-label").style.display = "none";
      };
      reader.readAsDataURL(input.files[0]);
    }

    function removeImage() {
      document.getElementById("img-slot").querySelector("input[type='file']").value = "";
      document.getElementById("img-preview").src = "";
      document.getElementById("img-preview").classList.remove("visible");
      document.getElementById("img-remove").classList.remove("visible");
      document.getElementById("img-icon").style.display  = "";
      document.getElementById("img-label").style.display = "";
    }
  </script>

</body>
</html>