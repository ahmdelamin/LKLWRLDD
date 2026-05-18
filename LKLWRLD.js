document.addEventListener("DOMContentLoaded", function () {

  // ── Discount Modal ──────────────────────────────────────────────────────────
  const modal = document.getElementById("discountModal");
  if (modal) modal.style.display = "flex";

  // ── Category welcome alerts ─────────────────────────────────────────────────
  const categoryAlerts = {
    "Summer Wear"  : "Welcome to the Summer Collection",
    "Street Wear"  : "Welcome to the Streetwear Collection",
    "Oldmoney Wear": "Welcome to the Old Money Collection",
    "Sport Wear"   : "Welcome to the Sportwear Collection",
  };
  const cat = document.body.dataset.category;
  if (cat && categoryAlerts[cat]) {
    alert(categoryAlerts[cat]);
  }

  // ── Carousel ────────────────────────────────────────────────────────────────
  // Wrapped in a null check so pages without a carousel don't crash
  const slidesContainer = document.getElementById("slides-container");
  const slides          = document.querySelectorAll(".slide");
  const prevButton      = document.getElementById("slide-arrow-prev");
  const nextButton      = document.getElementById("slide-arrow-next");

  if (slidesContainer && slides.length > 0) {
    let currentIndex   = 0;
    const totalSlides  = slides.length;
    const intervalDelay = 3000;
    let autoSlideInterval;

    function goToSlide(index) {
      const slideWidth = slides[0].clientWidth;
      slidesContainer.scrollLeft = slideWidth * index;
    }

    function autoSlide() {
      currentIndex = (currentIndex + 1) % totalSlides;
      goToSlide(currentIndex);
    }

    function startAutoSlide() {
      autoSlideInterval = setInterval(autoSlide, intervalDelay);
    }

    function resetAutoSlide() {
      clearInterval(autoSlideInterval);
      startAutoSlide();
    }

    if (nextButton && prevButton) {
      nextButton.addEventListener("click", () => {
        currentIndex = (currentIndex + 1) % totalSlides;
        goToSlide(currentIndex);
        resetAutoSlide();
      });

      prevButton.addEventListener("click", () => {
        currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
        goToSlide(currentIndex);
        resetAutoSlide();
      });
    }

    startAutoSlide();
  }

}); // end DOMContentLoaded


// ── Discount Modal helpers ────────────────────────────────────────────────────
function closeModal() {
  const modal = document.getElementById("discountModal");
  if (modal) modal.style.display = "none";
}

function copyCode() {
  const codeEl = document.getElementById("codeText");
  if (!codeEl) return;
  navigator.clipboard.writeText(codeEl.innerText);
  alert("Discount code copied!");
  closeModal();
}


// ── Dropdown menu ─────────────────────────────────────────────────────────────
function toggleMenu() {
  const menu = document.getElementById("menu");
  if (menu) menu.classList.toggle("open");
}

// Close menu if user clicks outside of it
document.addEventListener("click", function (e) {
  const menu   = document.getElementById("menu");
  const dropBtn = document.querySelector(".dropbtn");
  if (!menu) return;
  if (!menu.contains(e.target) && e.target !== dropBtn) {
    menu.classList.remove("open");
  }
});


// ── Show More / Show Less toggle ──────────────────────────────────────────────
function toggleItems() {
  const moreItems = document.querySelector(".moreitems");
  const btn       = document.getElementById("toggleBtn");
  if (!moreItems || !btn) return;

  if (moreItems.style.display === "none" || moreItems.style.display === "") {
    moreItems.style.display = "block";
    btn.textContent = "Show Less";
  } else {
    moreItems.style.display = "none";
    btn.textContent = "More Items";
  }
}


// ── Shopping Cart ─────────────────────────────────────────────────────────────
let cartItems = [];

function addToCart(brand, description, imgSrc, price) {
  const existing = cartItems.find(item => item.description === description);

  if (existing) {
    existing.quantity += 1;
  } else {
    cartItems.push({ brand, description, imgSrc, price, quantity: 1 });
  }

  updateCart();
  openCart();
}

function updateCart() {
  const cartItemsDiv = document.getElementById("cart-items");
  const cartTotal    = document.getElementById("cart-total");
  const cartCount    = document.getElementById("cart-count");
  if (!cartItemsDiv || !cartTotal || !cartCount) return;

  cartItemsDiv.innerHTML = "";
  let total = 0;

  cartItems.forEach((item, index) => {
    total += item.price * item.quantity;

    cartItemsDiv.innerHTML += `
      <div class="cart-item">
        <img src="${item.imgSrc}" alt="${item.description}">
        <div>
          <strong>${item.brand}</strong>
          <p>${item.description}</p>
          <p>${item.price} EGP x ${item.quantity}</p>
        </div>
        <button onclick="removeFromCart(${index})">✕</button>
      </div>
    `;
  });

  cartTotal.textContent = "Total: " + total + " EGP";
  cartCount.textContent = cartItems.length;
}

function removeFromCart(index) {
  cartItems.splice(index, 1);
  updateCart();
}

function openCart() {
  const cart = document.getElementById("cartModal");
  if (cart) cart.classList.add("open");
}

function closeCart() {
  const cart = document.getElementById("cartModal");
  if (cart) cart.classList.remove("open");
}


// ── Make an Outfit side panel ─────────────────────────────────────────────────
function openPanel() {
  const panel   = document.getElementById("rightPanel");
  const overlay = document.getElementById("overlay");
  if (panel)   panel.classList.add("open");
  if (overlay) overlay.classList.add("open");
}

function closePanel() {
  const panel   = document.getElementById("rightPanel");
  const overlay = document.getElementById("overlay");
  if (panel)   panel.classList.remove("open");
  if (overlay) overlay.classList.remove("open");
}