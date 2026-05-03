<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sweet Cup Cake Collection</title>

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
</style>
</head>

<body>

<div class="navbar">
  <div class="logo">Zeya's Bakery</div>

  <div class="menu">
    <a href="index.php">Home</a>
    <a href="#">Categories</a>
    <a href="#">About</a>
    <a href="#">Contact</a>
  </div>

  <div class="cart-box" onclick="goToCart()">
    <img src="img/cart.png">
    <span id="cartCount">0</span>
  </div>
</div>

<div class="line"></div>

<div class="container">
<h1>Sweet Cup Cake Collection</h1>

<div class="grid">

<div class="card">
<h3>Strawberry Bliss</h3>
<img src="img/strawberry-cupcake.jpg">
<button class="btn" onclick="addToCart('Strawberry Bliss','img/strawberry-cupcake.jpg',30000)">ADD TO CART</button>
</div>

<div class="card">
<h3>Blueberry Dream</h3>
<img src="img/blueberry-cupcake.jpg">
<button class="btn" onclick="addToCart('Blueberry Dream','img/blueberry-cupcake.jpg',32000)">ADD TO CART</button>
</div>

<div class="card">
<h3>Mango Sunshine</h3>
<img src="img/mango-cupcake.jpg">
<button class="btn" onclick="addToCart('Mango Sunshine','img/mango-cupcake.jpg',30000)">ADD TO CART</button>
</div>

<div class="card">
<h3>Choco Heaven</h3>
<img src="img/choco-cupcake.jpg">
<button class="btn" onclick="addToCart('Choco Heaven','img/choco-cupcake.jpg',35000)">ADD TO CART</button>
</div>

<div class="card">
<h3>Choco Lava Cupcake</h3>
<img src="img/lava-cupcake.jpg">
<button class="btn" onclick="addToCart('Choco Lava Cupcake','img/lava-cupcake.jpg',35000)">ADD TO CART</button>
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

/* ✅ FIX UTAMA */
function addToCart(name, image, price){
  let cart = getCart();

  // biar ga dobel item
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

  console.log("CART:", cart); // debug

  // tetap pindah ke cart-cake
  let url = "cart-cake.php?name=" + encodeURIComponent(name)
          + "&image=" + encodeURIComponent(image)
          + "&price=" + price;

  window.location.href = url;
}

function updateCartCount(){
  let cart = getCart();
  let count = cart.reduce((sum, item) => sum + item.quantity, 0);
  let el = document.getElementById("cartCount");
  if(el){
    el.innerText = count;
  }
}

function goToCart(){
  window.location.href = "cart.php"; // 🔥 langsung ke cart utama
}

document.addEventListener("DOMContentLoaded", function(){
  updateCartCount();
});
</script>

</body>
</html>