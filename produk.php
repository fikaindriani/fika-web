<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Manajemen Produk</title>

<style>
body {
  margin:0;
  font-family: Georgia, serif;
  background:#e8bcbc;
}

/* NAVBAR SAMA SEPERTI PESANAN.PHP */
.navbar {
  display:flex;
  justify-content:space-between;
  align-items: center;
  background:#d69a9a;
  padding:15px 25px;
  border-radius:20px;
  margin:10px;
}

.nav-left { 
  display:flex; 
  gap:15px; 
  flex-wrap: wrap;
}

.nav-left a {
  padding:10px 25px;
  border-radius:30px;
  background:#f3cfcf;
  text-decoration: none;
  color: black;
  transition: 0.3s;
}

.nav-left a:hover {
  background:#c97d7d;
  color:white;
}

.nav-left a.active {
  background:#c97d7d;
  color:white;
}

.nav-right { 
  display:flex; 
  gap:10px; 
  align-items: center;
}

.btn-top {
  background:#c97d7d;
  border:none;
  padding:10px 18px;
  border-radius:20px;
  color:white;
  cursor:pointer;
  font-family: Georgia, serif;
  font-size: 14px;
  transition: 0.3s;
}

.btn-top:hover {
  background:#b45b5b;
}

.container {
  padding:30px;
}

/* TOMBOL TAMBAH PRODUK */
.add-btn {
  margin-bottom:15px;
  background:#c97d7d;
  border:none;
  padding:10px 20px;
  border-radius:20px;
  color:white;
  cursor:pointer;
  font-family: Georgia, serif;
  font-size: 14px;
}

.add-btn:hover {
  background:#b45b5b;
}

/* TABEL DENGAN GARIS TEPI WARNA COKLAT */
table {
  width:100%;
  border-collapse:collapse;
  background:#d9a8a8;
}

th, td {
  border:3px solid #8B5A2B; /* WARNA COKLAT */
  text-align:center;
  padding:12px;
}

th {
  background:#c97d7d;
  color:white;
}

td {
  background:#f3cfcf;
}

/* TOMBOL AKSI EDIT & HAPUS */
.action-btn {
  padding:6px 14px;
  border:none;
  border-radius:20px;
  cursor:pointer;
  font-family: Georgia, serif;
  margin:0 3px;
}

.edit-btn { 
  background:#f4f6d2; 
}

.delete-btn { 
  background:#ffc5c9; 
}

/* MODAL POPUP */
.modal {
  display:none;
  position:fixed;
  top:0;left:0;
  width:100%;height:100%;
  background:rgba(0,0,0,0.4);
  justify-content:center;
  align-items:center;
  z-index:999;
}

.modal-box {
  background:white;
  padding:25px;
  border-radius:20px;
  width:320px;
  text-align:center;
}

.modal-box h3 {
  margin-top:0;
  color:#8B5A2B;
}

.modal-box input, .modal-box select {
  width:100%;
  padding:10px;
  margin-bottom:12px;
  border-radius:10px;
  border:2px solid #d69a9a;
  font-family: Georgia, serif;
}

.modal-box button {
  background:#c97d7d;
  border:none;
  padding:8px 16px;
  border-radius:20px;
  color:white;
  cursor:pointer;
  margin:5px;
  font-family: Georgia, serif;
}

.modal-box button:hover {
  background:#b45b5b;
}
</style>
</head>

<body>

<!-- NAVBAR SAMA DENGAN PESANAN.PHP -->
<div class="navbar">
  <div class="nav-left">
    <a href="dashboard-admin.php">DASHBOARD</a>
    <a href="produk.php" class="active">MANAJEMEN PRODUK</a>
    <a href="pesanan.php">MANAJEMEN PESANAN</a>
    <a href="detail_pesanan.php">DETAIL PESANAN</a>
    <a href="kategori.php">KATEGORI</a>
    <a href="logout.php">LOGOUT</a>
  </div>
  <div class="nav-right">
    <button class="btn-top" onclick="printPDF()">Cetak PDF</button>
  </div>
</div>

<div class="container">
  <button class="add-btn" onclick="openModal()">+ Tambah Produk</button>
  <div id="table"></div>
</div>

<!-- MODAL TAMBAH/EDIT -->
<div class="modal" id="modal">
  <div class="modal-box">
    <h3 id="modalTitle">Tambah Produk</h3>
    <input type="text" id="nama" placeholder="Nama Produk">
    <select id="kategori">
      <option>Bread / Roti</option>
      <option>Cakes</option>
      <option>Special Cakes</option>
      <option>Cupcakes</option>
      <option>Puff Pastry</option>
      <option>Cookies</option>
      <option>Eid Special Treats</option>
      <option>Traditional Cakes</option>
      <option>Dessert</option>
    </select>
    <button onclick="save()">Simpan</button>
    <button onclick="closeModal()">Batal</button>
  </div>
</div>

<script>
// DATA PRODUK (SAMA SEPERTI SEBELUMNYA)
let data = [
  {nama:"Classic Bread",kategori:"Bread / Roti"},
  {nama:"Strawberry Jam Bread",kategori:"Bread / Roti"},
  {nama:"Cheese Sweet Bread",kategori:"Bread / Roti"},
  {nama:"Choco Crunch Bread",kategori:"Bread / Roti"},
  {nama:"Butter Milk Bread",kategori:"Bread / Roti"},
  {nama:"Chocolate Cream Bread",kategori:"Bread / Roti"},
  {nama:"Peanut Butter Bread",kategori:"Bread / Roti"},
  {nama:"Nutella Bread",kategori:"Bread / Roti"},
  {nama:"Cream Cheese Bread",kategori:"Bread / Roti"},

  {nama:"Strawberry Shortcake",kategori:"Cakes"},
  {nama:"Mango Delight Cake",kategori:"Cakes"},
  {nama:"Mixed Fruit Cake",kategori:"Cakes"},
  {nama:"Chocolate Fudge Cake",kategori:"Cakes"},
  {nama:"Dark Chocolate Cake",kategori:"Cakes"},
  {nama:"Choco Lava Cake",kategori:"Cakes"},
  {nama:"Vanilla Cream Cake",kategori:"Cakes"},
  {nama:"Black Forest Cake",kategori:"Cakes"},
  {nama:"Red Velvet Cake",kategori:"Cakes"},
  {nama:"Classic Cheesecake",kategori:"Cakes"},
  {nama:"Matcha Cheesecake",kategori:"Cakes"},
  {nama:"Lotus Biscoff Cheesecake",kategori:"Cakes"},

  {nama:"Custom Name Cake",kategori:"Special Cakes"},
  {nama:"Kids Theme Cake",kategori:"Special Cakes"},
  {nama:"Mango Cream Cake",kategori:"Special Cakes"},
  {nama:"Fruit Layer Cake",kategori:"Special Cakes"},
  {nama:"Wedding Cake",kategori:"Special Cakes"},
  {nama:"Tiramisu Cake",kategori:"Special Cakes"},

  {nama:"Strawberry Bliss",kategori:"Cupcakes"},
  {nama:"Blueberry Dream",kategori:"Cupcakes"},
  {nama:"Mango Sunshine",kategori:"Cupcakes"},
  {nama:"Choco Heaven",kategori:"Cupcakes"},
  {nama:"Dark Choco Fantasy",kategori:"Cupcakes"},
  {nama:"Choco Creamy",kategori:"Cupcakes"},
  {nama:"Vanilla Cream Cupcake",kategori:"Cupcakes"},
  {nama:"Pinky Sweet Cupcake",kategori:"Cupcakes"},
  {nama:"Velvet Bloom",kategori:"Cupcakes"},
  {nama:"Golden Crumble",kategori:"Cupcakes"},
  {nama:"Soft Butter Bliss",kategori:"Cupcakes"},
  {nama:"Choco Lava Cupcake",kategori:"Cupcakes"},

  {nama:"Butter Croissant",kategori:"Puff Pastry"},
  {nama:"Chocolate Croissant",kategori:"Puff Pastry"},
  {nama:"Cheese Puff",kategori:"Puff Pastry"},
  {nama:"Chicken Puff",kategori:"Puff Pastry"},
  {nama:"Blueberry Pastry",kategori:"Puff Pastry"},

  {nama:"Strawberry Cookies",kategori:"Cookies"},
  {nama:"Berry Crunch Cookies",kategori:"Cookies"},
  {nama:"Lemon Zest Cookies",kategori:"Cookies"},
  {nama:"Double Choco Chip Cookies",kategori:"Cookies"},
  {nama:"Choco Melt Cookies",kategori:"Cookies"},
  {nama:"Dark Choco Bites",kategori:"Cookies"},
  {nama:"Caramel Crunch Cookies",kategori:"Cookies"},
  {nama:"Honey Butter Cookies",kategori:"Cookies"},
  {nama:"Vanilla Sugar Cookies",kategori:"Cookies"},
  {nama:"Velvet Cookies",kategori:"Cookies"},
  {nama:"Matcha Cookies",kategori:"Cookies"},
  {nama:"Pinky Cookies",kategori:"Cookies"},

  {nama:"Nastar Premium",kategori:"Eid Special Treats"},
  {nama:"Kastengel Cheese",kategori:"Eid Special Treats"},
  {nama:"Putri Salju",kategori:"Eid Special Treats"},
  {nama:"Lidah Kucing",kategori:"Eid Special Treats"},
  {nama:"Kue Semprit",kategori:"Eid Special Treats"},
  {nama:"Kue Sagu Keju",kategori:"Eid Special Treats"},

  {nama:"Putu Ayu",kategori:"Traditional Cakes"},
  {nama:"Klepon",kategori:"Traditional Cakes"},
  {nama:"Onde-onde",kategori:"Traditional Cakes"},
  {nama:"Lupis",kategori:"Traditional Cakes"},
  {nama:"Serabi",kategori:"Traditional Cakes"},
  {nama:"Dadar Gulung",kategori:"Traditional Cakes"},
  {nama:"Cake Pisang",kategori:"Traditional Cakes"},
  {nama:"Bolu Mekar",kategori:"Traditional Cakes"},
  {nama:"Kue Talam",kategori:"Traditional Cakes"},
  {nama:"Getuk",kategori:"Traditional Cakes"},
  {nama:"Nagasari",kategori:"Traditional Cakes"},
  {nama:"Kue Lapis",kategori:"Traditional Cakes"},

  {nama:"Strawberry Dessert Cup",kategori:"Dessert"},
  {nama:"Mango Dessert Box",kategori:"Dessert"},
  {nama:"Berry Cream Delight",kategori:"Dessert"},
  {nama:"Chocolate Dessert Box",kategori:"Dessert"},
  {nama:"Choco Lava Dessert",kategori:"Dessert"},
  {nama:"Brownies Fudge",kategori:"Dessert"},
  {nama:"Tiramisu Cup",kategori:"Dessert"},
  {nama:"Mille Crepe",kategori:"Dessert"},
  {nama:"Red Velvet Dessert",kategori:"Dessert"},
  {nama:"Jelly Dessert",kategori:"Dessert"},
  {nama:"Milk Pudding",kategori:"Dessert"},
  {nama:"Caramel Pudding",kategori:"Dessert"}
];

let editIndex = null;

function render() {
  let html = `<table>
    <thead>
      <tr><th>Nama Produk</th><th>Kategori</th><th>Aksi</th></tr>
    </thead>
    <tbody>`;
  
  data.forEach((d, i) => {
    html += `<tr>
      <td>${d.nama}</td>
      <td>${d.kategori}</td>
      <td>
        <button class="action-btn edit-btn" onclick="edit(${i})">Edit</button>
        <button class="action-btn delete-btn" onclick="hapus(${i})">Hapus</button>
      </td>
    　</tr>`;
  });
  
  html += `</tbody></table>`;
  document.getElementById("table").innerHTML = html;
}

function hapus(i) {
  if(confirm("Yakin ingin menghapus produk ini?")) {
    data.splice(i, 1);
    render();
  }
}

function edit(i) {
  editIndex = i;
  document.getElementById("nama").value = data[i].nama;
  document.getElementById("kategori").value = data[i].kategori;
  document.getElementById("modalTitle").innerText = "Edit Produk";
  document.getElementById("modal").style.display = "flex";
}

function openModal() {
  editIndex = null;
  document.getElementById("nama").value = "";
  document.getElementById("kategori").value = "Bread / Roti";
  document.getElementById("modalTitle").innerText = "Tambah Produk";
  document.getElementById("modal").style.display = "flex";
}

function closeModal() {
  document.getElementById("modal").style.display = "none";
}

function save() {
  let nama = document.getElementById("nama").value.trim();
  let kategori = document.getElementById("kategori").value;
  
  if(nama == "") {
    alert("Nama produk tidak boleh kosong!");
    return;
  }
  
  if(editIndex === null) {
    data.push({nama, kategori});
  } else {
    data[editIndex] = {nama, kategori};
  }
  
  closeModal();
  render();
}

function printPDF() {
  window.print();
}

// INIT RENDER
render();
</script>

</body>
</html>