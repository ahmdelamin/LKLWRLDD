<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>LKLWRLD</title>
    <link rel="stylesheet" href="LKLWRLD.css" />
</head>
<body>

    <!-- HEADER -->
    <div class="Header">
        <img class="LOGO" src="media/LKLWRLD.png" />

        <div class="Header-buttons">
            <a href="HomePage.php">Home</a>
            <a href="AboutUs.html">About Us</a>
            <a href="Category.html">Categories</a>
            <a href="managerdashboard.php">Dashboard</a>
</div>
    </div>

    <!-- LANDING -->
    <div class="landing">
        <div>
            <h2 class="landing-title">STEP INTO THE SHOWROOM</h2>
        </div>
        <div class="Browsebutton">
            <a href="Categories.html" class="Browsebutton">Browse Categories</a>
        </div>
    </div>

    <!-- TOP BRANDS -->
    <div class="homecategory1">
        <h2 class="h2">TOP BRANDS</h2>
    </div>

    <div class="models">
    <?php
        $conn = mysqli_connect("localhost", "root", "", "lklwrld");

        if (!$conn) {
            echo "Failed connection";
            die();
        }

        $stmt   = "SELECT * FROM `brand`";
        $result = mysqli_query($conn, $stmt);

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<div class='card'>";
            echo "  <div class='card-body'>";
            echo "      <h5 class='card-title'>"  . htmlspecialchars($row["Brand_Name"])       . "</h5>";
            echo "      <p class='card-text'>"    . htmlspecialchars($row["Brand_Description"]) . "</p>";
            echo "      <a href='"                . htmlspecialchars($row["Brand_link"])         . "' class='btn-btn'>Visit " . htmlspecialchars($row["Brand_Name"]) . "</a>";
            echo "  </div>";
            echo "</div>";
        }

        mysqli_close($conn);
    ?>
    </div>

    <!-- CAROUSEL -->
    <section class="slider-wrapper">
        <button class="slide-arrow" id="slide-arrow-prev">&#8249;</button>
        <button class="slide-arrow" id="slide-arrow-next">&#8250;</button>
        <ul class="slides-container" id="slides-container">
            <li class="slide"><img src="media/CARO1.png"     alt="Image 1"></li>
            <li class="slide"><img src="media/CAROVideo.gif" alt="Image 2"></li>
            <li class="slide"><img src="media/CARO2.png"     alt="Image 3"></li>
        </ul>
    </section>

    <!-- FOOTER -->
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

</body>
</html>