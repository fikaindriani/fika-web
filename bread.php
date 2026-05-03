<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bakery Bread Selection</title>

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
<h1>Bakery Bread Selection</h1>

<div class="grid">

<div class="card">
<h3>Strawberry Jam Bread</h3>
<img src="img/strawberry-bread.jpg">
<button class="btn" onclick="addToCart('Strawberry Jam Bread',30000,'img/strawberry-bread.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Cheese Sweet Bread</h3>
<img src="img/cheese-bread.jpg">
<button class="btn" onclick="addToCart('Cheese Sweet Bread',32000,'img/cheese-bread.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Choco Crunch Bread</h3>
<img src="img/choco-crunch.jpg">
<button class="btn" onclick="addToCart('Choco Crunch Bread',33000,'img/choco-crunch.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Butter Milk Bread</h3>
<img src="img/butter-bread.jpg">
<button class="btn" onclick="addToCart('Butter Milk Bread',28000,'img/butter-bread.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Chocolate Cream Bread</h3>
<img src="img/choco-cream.jpg">
<button class="btn" onclick="addToCart('Chocolate Cream Bread',35000,'img/choco-cream.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Peanut Butter Bread</h3>
<img src="img/peanut.jpg">
<button class="btn" onclick="addToCart('Peanut Butter Bread',30000,'img/peanut.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Nutella Bread</h3>
<img src="img/nutella.jpg">
<button class="btn" onclick="addToCart('Nutella Bread',34000,'img/nutella.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Cream Cheese Bread</h3>
<img src="img/cream-cheese.jpg">
<button class="btn" onclick="addToCart('Cream Cheese Bread',32000,'img/cream-cheese.jpg')">ADD TO CART</button>
</div>

<div class="card">
<h3>Classic Bread</h3>
<img src="img/classic.jpg">
<button class="btn" onclick="addToCart('Classic Bread',25000,'img/classic.jpg')">ADD TO CART</button>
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

/* ✅ SAMA PERSIS KAYAK CAKE */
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

  let url = "cart-bread.php?name=" + encodeURIComponent(name)
          + "&price=" + price
          + "&image=" + encodeURIComponent(image);

  window.location.href = url;
}

/* 🔢 CART ICON */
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