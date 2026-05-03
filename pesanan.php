<?php include "koneksi.php"; ?>

<?php
if(isset($_GET['aksi'])){
  $id = $_GET['id'];
  $aksi = $_GET['aksi'];

  if($aksi == "terima"){
    $conn->query("UPDATE pesanan SET status='Di Proses' WHERE id_pesanan=$id");
    echo "<script>alert('Pesanan diterima dan diproses'); window.location='pesanan.php';</script>";
    exit;
  }elseif($aksi == "tolak"){
    $conn->query("UPDATE pesanan SET status='Ditolak' WHERE id_pesanan=$id");
    echo "<script>alert('Pesanan ditolak'); window.location='pesanan.php';</script>";
    exit;
  }elseif($aksi == "proses"){
    $conn->query("UPDATE pesanan SET status='Di Proses' WHERE id_pesanan=$id");
    echo "<script>alert('Status diubah ke Di Proses'); window.location='pesanan.php';</script>";
    exit;
  }elseif($aksi == "kemas"){
    $conn->query("UPDATE pesanan SET status='Di Kemas' WHERE id_pesanan=$id");
    echo "<script>alert('Status diubah ke Di Kemas'); window.location='pesanan.php';</script>";
    exit;
  }elseif($aksi == "antar"){
    $conn->query("UPDATE pesanan SET status='Di Antar' WHERE id_pesanan=$id");
    echo "<script>alert('Status diubah ke Di Antar'); window.location='pesanan.php';</script>";
    exit;
  }elseif($aksi == "sampai"){
    $conn->query("UPDATE pesanan SET status='Sampai' WHERE id_pesanan=$id");
    echo "<script>alert('Pesanan telah sampai'); window.location='pesanan.php';</script>";
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Manajemen Pesanan</title>

<style>
body{
  margin:0;
  font-family: Georgia, serif;
  background:#e8bcbc;
}

.navbar{
  display:flex;
  justify-content:space-between;
  align-items: center;
  background:#d69a9a;
  padding:15px 25px;
  border-radius:20px;
  margin:10px;
}

.nav-left{ 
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

.nav-left a.active {
  background:#c97d7d;
  color:white;
}

.nav-right{ 
  display:flex; 
  gap:10px; 
  align-items: center;
}

.btn-top, .btn-logout {
  background:#c97d7d;
  border:none;
  padding:10px 18px;
  border-radius:20px;
  color:white;
  cursor:pointer;
  text-decoration: none;
  font-family: Georgia, serif;
  font-size: 14px;
  transition: 0.3s;
}

.btn-top:hover, .btn-logout:hover {
  background:#b45b5b;
}

.container{ padding:30px; }

table{
  width:100%;
  border-collapse:collapse;
  background:#d9a8a8;
}

th, td{
  border:3px solid black;
  text-align:center;
  padding:12px;
}

.dropdown{
  position:relative;
  display: inline-block;
}

.dropbtn{
  background:#f4f6d2;
  padding:6px 16px;
  border-radius:20px;
  border:none;
  cursor:pointer;
}

.dropdown-content{
  display:none;
  position:absolute;
  background:#fff;
  border-radius:10px;
  top:35px;
  left:50%;
  transform:translateX(-50%);
  box-shadow:0 5px 10px rgba(0,0,0,0.2);
  z-index:999;
  min-width: 100px;
}

.dropdown-content a{
  display:block;
  padding:8px 12px;
  text-decoration:none;
  color:black;
  white-space: nowrap;
}

.dropdown-content a:hover {
  background:#f0f0f0;
}

.btn-terima{
  background:#f4f6d2;
  padding:6px 16px;
  border-radius:20px;
  text-decoration:none;
  color:black;
  display: inline-block;
  margin-right: 5px;
}

.btn-tolak{
  background:#fff;
  padding:6px 16px;
  border-radius:20px;
  text-decoration:none;
  color:black;
  display: inline-block;
}

.bukti-img{
  width:70px;
}
</style>
</head>

<body>

<div class="navbar">
  <div class="nav-left">
    <a href="dashboard-admin.php">DASHBOARD</a>
    <a href="produk.php">MANAJEMEN PRODUK</a>
    <a href="pesanan.php" class="active">MANAJEMEN PESANAN</a>
    <a href="detail_pesanan.php">DETAIL PESANAN</a>
    <a href="kategori.php">KATEGORI</a>
    <a href="logout.php">LOGOUT</a>
  </div>
  <div class="nav-right">
    <button class="btn-top" onclick="window.print()">Cetak PDF</button>
  </div>
</div>

<div class="container">
<table>
<thead>
<tr>
  <th>ID</th>
  <th>Nama</th>
  <th>No HP</th>
  <th>Produk</th>
  <th>Total</th>
  <th>Bukti</th>
  <th>Status</th>
  <th>Aksi</th>
</tr>
</thead>

<tbody>
<?php
$data = $conn->query("SELECT * FROM pesanan ORDER BY id_pesanan DESC");

while($row = $data->fetch_assoc()){
  $status = isset($row['status']) ? $row['status'] : 'Menunggu';

  echo "<tr>
    <td>{$row['id_pesanan']}</td>
    <td>{$row['nama']}</td>
    <td>{$row['telepon']}</td>
    <td>{$row['produk']}</td>
    <td>Rp. ".number_format($row['total_bayar'])."</td>
    <td>
      <img src='uploads/{$row['bukti']}' class='bukti-img'>
    </td>
    <td>
      <div class='dropdown'>
        <button class='dropbtn' onclick='toggleDropdown(this)'>$status</button>
        <div class='dropdown-content'>
          <a href='?aksi=proses&id={$row['id_pesanan']}'>Di Proses</a>
          <a href='?aksi=kemas&id={$row['id_pesanan']}'>Di Kemas</a>
          <a href='?aksi=antar&id={$row['id_pesanan']}'>Di Antar</a>
          <a href='?aksi=sampai&id={$row['id_pesanan']}'>Sampai</a>
          <a href='?aksi=tolak&id={$row['id_pesanan']}'>Ditolak</a>
        </div>
      </div>
    </td>
    <td>
      <a href='?aksi=terima&id={$row['id_pesanan']}' class='btn-terima'>Terima</a>
      <a href='?aksi=tolak&id={$row['id_pesanan']}' class='btn-tolak'>Tolak</a>
    </td>
  </tr>";
}
?>
</tbody>
</table>
</div>

<script>
function toggleDropdown(btn){
  document.querySelectorAll(".dropdown-content").forEach(el => {
    if(el !== btn.nextElementSibling){
      el.style.display = "none";
    }
  });

  let menu = btn.nextElementSibling;

  if(menu.style.display === "block"){
    menu.style.display = "none";
  } else {
    menu.style.display = "block";
  }
}

window.onclick = function(e){
  if(!e.target.matches('.dropbtn')){
    document.querySelectorAll(".dropdown-content").forEach(el => {
      el.style.display = "none";
    });
  }
}
</script>

</body>
</html>