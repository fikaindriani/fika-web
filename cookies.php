<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sweet Cookies Collection</title>

<style>
body{
  margin:0;
  font-family: Georgia, serif;
  background:#f3d6da;
}

.navbar{
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:15px 40px;
  background:#b57c83;
  flex-wrap:wrap;
}

.logo{
  background:#f3d6da;
  padding:8px 15px;
  border-radius:20px;
  font-weight:bold;
}

.menu{
  display:flex;
  gap:40px;
  font-weight:bold;
  flex-wrap:wrap;
}

.menu a{
  text-decoration:none;
  color:white;
  border-bottom:3px solid white;
}

.cart-box{
  position:relative;
  cursor:pointer;
}

.cart-box img{
  width:35px;
}

#cartCount{
  position:absolute;
  top:-5px;
  right:-8px;
  background:#3d2b1f;
  color:white;
  font-size:12px;
  width:18px;
  height:18px;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
}

.line{
  width:100%;
  height:4px;
  background:#3d2b1f;
}

.container{
  text-align:center;
  padding:30px;
}

h1{
  margin-bottom:40px;
  color:#5a3e2b;
}

.grid{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:40px;
  padding:0 40px;
}

.card img{
  width:100%;
  aspect-ratio:1/1;
  object-fit:cover;
  border-radius:15px;
}

.btn{
  margin-top:10px;
  padding:10px 20px;
  background:#b57c83;
  border-radius:20px;
  color:white;
  border:none;
  cursor:pointer;
}

.btn:hover{
  background:#3d2b1f;
}

@media(max-width:900px){
  .grid{
    grid-template-columns:repeat(2,1fr);
  }
}

@media(max-width:600px){
  .grid{
    grid-template-columns:1fr;
    padding:0 15px;
    gap:20px;
  }

  .navbar{
    flex-direction:column;
    gap:10px;
  }

  .menu{
    gap:20px;
    justify-content:center;
  }
}
</style>
</head>

<body>

<div class="navbar">
  <div class="logo">Zeya's Bakery</div>

  <div class="menu">
    <a href="index.php">Home</a>
    <a href="index.php#categories">Categories</a>
    <a href="index.php#about">About</a>
    <a href="index.php#contact">Contact</a>
  </div>

  <div class="cart-box" onclick="goToCart()">
    <img src="img/cart.png">
    <span id="cartCount">0</span>
  </div>
</div>

<div class="line"></div>

<div class="container">
<h1>Sweet Cookies Collection</h1>

<div class="grid">

<div class="card">
<h3>Strawberry Cookies</h3>
<img src="img/strawberry-cookies.jpg">
<button class="btn" onclick="addToCart('Strawberry Cookies',100000,'img/strawberry-cookies.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Berry Crunch Cookies</h3>
<img src="img/berry.jpg">
<button class="btn" onclick="addToCart('Berry Crunch Cookies',110000,'img/berry.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Lemon Zest Cookies</h3>
<img src="img/lemon.jpg">
<button class="btn" onclick="addToCart('Lemon Zest Cookies',100000,'img/lemon.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Double Choco Chip</h3>
<img src="img/double-choco.jpg">
<button class="btn" onclick="addToCart('Double Choco Chip',120000,'img/double-choco.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Choco Melt Cookies</h3>
<img src="img/choco-melt.jpg">
<button class="btn" onclick="addToCart('Choco Melt Cookies',120000,'img/choco-melt.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Dark Choco Bites</h3>
<img src="img/dark.jpg">
<button class="btn" onclick="addToCart('Dark Choco Bites',115000,'img/dark.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Caramel Crunch</h3>
<img src="img/caramel.jpg">
<button class="btn" onclick="addToCart('Caramel Crunch',118000,'img/caramel.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Honey Butter Cookies</h3>
<img src="img/honey.jpg">
<button class="btn" onclick="addToCart('Honey Butter Cookies',100000,'img/honey.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Vanilla Sugar Cookies</h3>
<img src="img/vanilla.jpg">
<button class="btn" onclick="addToCart('Vanilla Sugar Cookies',95000,'img/vanilla.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Velvet Cookies</h3>
<img src="img/velvet.jpg">
<button class="btn" onclick="addToCart('Velvet Cookies',110000,'img/velvet.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Matcha Cookies</h3>
<img src="img/matcha-cookie.jpg">
<button class="btn" onclick="addToCart('Matcha Cookies',110000,'img/matcha-cookie.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Pinky Cookies</h3>
<img src="img/pinky.jpg">
<button class="btn" onclick="addToCart('Pinky Cookies',100000,'img/pinky.jpg')">ADD TO CART</button>
</div>

</div>
</div>

<script>
function getCart(){
  return JSON.parse(localStorage.getItem("zeyaCart")) || [];
}

function saveCart(cart){
  localStorage.setItem("zeyaCart", JSON.stringify(cart));
}

/* ✅ ADD TO CART + REDIRECT KE DETAIL (SAMA KAYAK CAKE) */
function addToCart(name, price, image){
  let cart = getCart();

  let existing = cart.find(item => item.name === name && item.size === "Small");

  if(existing){
    existing.quantity += 1;
  } else {
    cart.push({
      name: name,
      image: image,
      price: price,
      quantity: 1,
      size: "Small"
    });
  }

  saveCart(cart);

  let url = "cart-cookies.php?name=" + encodeURIComponent(name)
          + "&price=" + price
          + "&image=" + encodeURIComponent(image);

  window.location.href = url;
}

/* 🔢 UPDATE CART ICON */
function updateCartCount(){
  let cart = getCart();
  let count = cart.reduce((sum, item) => sum + item.quantity, 0);
  document.getElementById("cartCount").innerText = count;
}

function goToCart(){
  window.location.href = "cart.php";
}

updateCartCount();
</script>

</body>
</html>