<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cart Spesial - Zeya's Bakery</title>

<style>
body{
  margin:0;
  font-family: Georgia, serif;
  background:#e8bcbc;
  color:#4a2c2c;
}

.navbar{
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:15px 40px;
  background:#d9a5a5;
}

.logo{
  background:#f3d6da;
  padding:10px 20px;
  border-radius:20px;
  font-weight:bold;
}

.menu a{
  margin:0 15px;
  text-decoration:none;
  color:#4a2c2c;
  font-weight:bold;
}

.nav-right{
  display:flex;
  align-items:center;
  gap:15px;
}

.back-btn{
  background:#c57474;
  border:none;
  padding:8px 15px;
  border-radius:20px;
  cursor:pointer;
  font-size:16px;
  color:white;
  font-weight:bold;
}

.cart-icon{
  font-size:22px;
  cursor:pointer;
}

.container{
  padding:40px;
}

h1{
  text-align:center;
  margin-bottom:30px;
}

.cart-item{
  display:flex;
  align-items:center;
  justify-content:space-between;
  background:#f3d6da;
  padding:15px;
  border-radius:15px;
  margin-bottom:15px;
}

.cart-item img{
  width:90px;
  height:90px;
  object-fit:cover;
  border-radius:10px;
}

.info{
  flex:1;
  margin-left:15px;
}

.qty{
  display:flex;
  align-items:center;
  gap:10px;
}

.qty button{
  width:35px;
  height:35px;
  border-radius:50%;
  border:none;
  cursor:pointer;
  background:#d88c8c;
  font-size:18px;
}

.total-box{
  text-align:right;
  margin-top:20px;
  font-size:20px;
  font-weight:bold;
}

.checkout-btn{
  margin-top:15px;
  padding:12px 25px;
  border:none;
  background:#c57474;
  color:white;
  border-radius:20px;
  cursor:pointer;
}
</style>
</head>

<body>

<div class="navbar">
  <div class="logo">Zeya’s Bakery</div>

  <div class="menu">
    <a href="index.php">Home</a>
    <a href="index.php#categories">Categories</a>
    <a href="index.php#about">About</a>
    <a href="index.php#contact">Contact</a>
  </div>

  <div class="nav-right">
    <button onclick="goBack()" class="back-btn">← Back</button>
    <div onclick="goHome()" class="cart-icon">🏠</div>
  </div>
</div>

<div class="container">
<h1>Cart Spesial Kamu</h1>

<div id="cartContainer"></div>

<div class="total-box">
Total: Rp <span id="total">0</span>
</div>

<center>
<button class="checkout-btn" onclick="checkout()">Checkout</button>
</center>

</div>

<script>
function getCart(){
  return JSON.parse(localStorage.getItem("zeyaCart")) || [];
}

function saveCart(cart){
  localStorage.setItem("zeyaCart", JSON.stringify(cart));
}

function formatRupiah(angka){
  return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function renderCart(){
  let cart = getCart();
  let container = document.getElementById("cartContainer");
  container.innerHTML = "";

  let total = 0;

  cart.forEach((item, index) => {
    let subtotal = item.price * item.quantity;
    total += subtotal;

    container.innerHTML += `
      <div class="cart-item">
        <img src="${item.image}">
        <div class="info">
          <b>${item.name}</b><br>
          Size: ${item.size || "-"}<br>
          Rp ${formatRupiah(item.price)}
        </div>

        <div class="qty">
          <button onclick="minus(${index})">-</button>
          <span>${item.quantity}</span>
          <button onclick="plus(${index})">+</button>
        </div>
      </div>
    `;
  });

  document.getElementById("total").innerText = formatRupiah(total);
}

function plus(i){
  let cart = getCart();
  cart[i].quantity++;
  saveCart(cart);
  renderCart();
}

function minus(i){
  let cart = getCart();
  if(cart[i].quantity > 1){
    cart[i].quantity--;
  } else {
    cart.splice(i, 1);
  }
  saveCart(cart);
  renderCart();
}

function checkout(){
  alert("Checkout berhasil (demo)");
  localStorage.removeItem("zeyaCart");
  renderCart();
}

function goBack(){
  window.history.back();
}

function goHome(){
  window.location.href = "index.php";
}

renderCart();
</script>

</body>
</html>