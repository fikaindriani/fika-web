<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Zeya's Cart</title>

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

.back-btn{
  background:#c57474;
  border:none;
  padding:8px 15px;
  border-radius:20px;
  cursor:pointer;
  color:white;
  font-weight:bold;
}

.container{
  padding:30px 40px;
}

.item{
  display:flex;
  gap:15px;
  margin-bottom:15px;
  background:#f3d6da;
  padding:15px;
  border-radius:20px;
  align-items:center;
}

.item img{
  width:90px;
  border-radius:15px;
}

.qty-btn{
  width:28px;
  height:28px;
  border:none;
  border-radius:50%;
  background:#d88c8c;
  cursor:pointer;
}

.delete{
  background:#b33939;
  color:white;
  border:none;
  padding:5px 10px;
  border-radius:10px;
  cursor:pointer;
  margin-top:5px;
}

.total-box{
  margin-top:20px;
  padding:20px;
  background:#d9a5a5;
  border-radius:20px;
  display:flex;
  justify-content:space-between;
  align-items:center;
}

.checkout{
  background:#4a2c2c;
  color:white;
  border:none;
  padding:10px 20px;
  border-radius:20px;
  cursor:pointer;
}
</style>
</head>

<body>

<div class="navbar">
  <button onclick="goBack()" class="back-btn">← Back</button>
  <h2>🛒 Cart Zeya</h2>
  <div></div>
</div>

<div class="container">
  <div id="cartList"></div>

  <div class="total-box">
    <h3>Total: Rp <span id="totalAll">0</span></h3>
    <button class="checkout" onclick="checkout()">Checkout</button>
  </div>
</div>

<script>
function formatRupiah(num){
  return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

let cart = JSON.parse(localStorage.getItem("zeyaCart")) || [];

function render(){
  let html = "";
  let total = 0;

  if(cart.length === 0){
    document.getElementById("cartList").innerHTML = "<p>Cart kosong 😢</p>";
    document.getElementById("totalAll").innerText = "0";
    return;
  }

  cart.forEach((item, i) => {

    let subtotal = item.price * item.quantity;
    total += subtotal;

    html += `
      <div class="item">
        <input type="checkbox" class="selectItem" data-index="${i}" checked>

        <img src="${item.image}">

        <div style="flex:1">
          <b>${item.name}</b><br>
          Size: ${item.size || "-"}<br>
          Rp ${formatRupiah(item.price)}<br><br>

          Qty:
          <button class="qty-btn" onclick="minus(${i})">-</button>
          ${item.quantity}
          <button class="qty-btn" onclick="plus(${i})">+</button>
          <br><br>

          Subtotal: Rp ${formatRupiah(subtotal)}<br><br>

          <button class="delete" onclick="hapus(${i})">Hapus</button>
        </div>
      </div>
    `;
  });

  document.getElementById("cartList").innerHTML = html;
  document.getElementById("totalAll").innerText = formatRupiah(total);
}

/* EDIT QTY */
function plus(i){
  cart[i].quantity++;
  save();
}

function minus(i){
  if(cart[i].quantity > 1){
    cart[i].quantity--;
  } else {
    cart.splice(i,1);
  }
  save();
}

/* HAPUS */
function hapus(i){
  cart.splice(i,1);
  save();
}

function save(){
  localStorage.setItem("zeyaCart", JSON.stringify(cart));
  render();
}

/* CHECKOUT PILIHAN */
function checkout(){
  let selected = [];

  document.querySelectorAll(".selectItem").forEach(cb => {
    if(cb.checked){
      let i = cb.dataset.index;
      selected.push(cart[i]);
    }
  });

  if(selected.length === 0){
    alert("Pilih dulu item yang mau di checkout!");
    return;
  }

  localStorage.setItem("checkoutCart", JSON.stringify(selected));

  window.location.href = "payment.php";
}

function goBack(){
  window.history.back();
}

render();
</script>

</body>
</html>