<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sweet Cake Collection</title>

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
<h1>Sweet Cake Collection</h1>

<div class="grid">

<div class="card">
<h3>Strawberry Shortcake</h3>
<img src="img/strawberry-shortcake.jpg">
<button class="btn" onclick="addToCart('Strawberry Shortcake',120000,'img/strawberry-shortcake.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Mango Delight Cake</h3>
<img src="img/mango-cake.jpg">
<button class="btn" onclick="addToCart('Mango Delight Cake',125000,'img/mango-cake.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Mixed Fruit Cake</h3>
<img src="img/mixed-fruit-cake.jpg">
<button class="btn" onclick="addToCart('Mixed Fruit Cake',130000,'img/mixed-fruit-cake.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Chocolate Fudge Cake</h3>
<img src="img/choco-fudge.jpg">
<button class="btn" onclick="addToCart('Chocolate Fudge Cake',135000,'img/choco-fudge.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Dark Chocolate Cake</h3>
<img src="img/dark-choco.jpg">
<button class="btn" onclick="addToCart('Dark Chocolate Cake',140000,'img/dark-choco.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Choco Lava Cake</h3>
<img src="img/lava-cake.jpg">
<button class="btn" onclick="addToCart('Choco Lava Cake',130000,'img/lava-cake.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Vanilla Cream Cake</h3>
<img src="img/vanilla-cake.jpg">
<button class="btn" onclick="addToCart('Vanilla Cream Cake',120000,'img/vanilla-cake.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Black Forest Cake</h3>
<img src="img/black-forest.jpg">
<button class="btn" onclick="addToCart('Black Forest Cake',135000,'img/black-forest.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Red Velvet Cake</h3>
<img src="img/red-velvet.jpg">
<button class="btn" onclick="addToCart('Red Velvet Cake',140000,'img/red-velvet.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Classic Cheesecake</h3>
<img src="img/classic-cheese.jpg">
<button class="btn" onclick="addToCart('Classic Cheesecake',130000,'img/classic-cheese.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Matcha Cheesecake</h3>
<img src="img/matcha-cheese.jpg">
<button class="btn" onclick="addToCart('Matcha Cheesecake',135000,'img/matcha-cheese.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Lotus Biscoff Cheesecake</h3>
<img src="img/biscoff-cheese.jpg">
<button class="btn" onclick="addToCart('Lotus Biscoff Cheesecake',140000,'img/biscoff-cheese.jpg')">ADD TO CART</button>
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

/* ✅ ADD TO CART LANGSUNG SIMPAN */
function addToCart(name, price, image){
  let cart = getCart();

  // cek kalau sudah ada (biar ga dobel item)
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

  console.log("CART SEKARANG:", cart);

  // pindah ke halaman detail
  let url = "cart-cake.php?name=" + encodeURIComponent(name)
          + "&price=" + price
          + "&image=" + encodeURIComponent(image);

  window.location.href = url;
}

/* 🔢 UPDATE ICON CART */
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