<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Detail Pesanan</title>

<style>
body {
  font-family: Georgia, serif;
  background: #e7bcbc;
  padding: 20px;
  margin: 0;
}

.nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: #d89c9c;
  padding: 15px 20px;
  border-radius: 15px;
}

.menu {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.menu a {
  padding: 10px 18px;
  background: #f3c5c5;
  border-radius: 20px;
  text-decoration: none;
  color: black;
  white-space: nowrap;
  transition: 0.3s;
}

.menu a:hover {
  background: #c47d7d;
  color: white;
}

.menu a.active {
  background: #c47d7d;
  color: white;
}

.right {
  display: flex;
  gap: 10px;
}

.btn {
  background: #c47d7d;
  padding: 8px 15px;
  border-radius: 15px;
  color: white;
  text-decoration: none;
  border: none;
  cursor: pointer;
  font-family: Georgia, serif;
  font-size: 14px;
  transition: 0.3s;
}

.btn:hover {
  background: #a86b6b;
}

table {
  width: 100%;
  margin-top: 30px;
  border-collapse: collapse;
  background: #e3a8a8;
}

th, td {
  border: 3px solid #8B5A2B;
  padding: 15px;
  text-align: center;
}

th {
  background: #d89c9c;
  color: white;
}

td {
  background: #f3cfcf;
}

img {
  width: 80px;
  border-radius: 10px;
}

/* Sembunyikan tombol cetak saat print */
@media print {
  .nav {
    display: none;
  }
  h2 {
    margin-top: 0;
  }
  .btn-print {
    display: none;
  }
  th, td {
    border: 2px solid black;
  }
}
</style>

</head>

<body>

<div class="nav">
  <div class="menu">
    <a href="dashboard-admin.php">DASHBOARD</a>
    <a href="produk.php">MANAJEMEN PRODUK</a>
    <a href="pesanan.php">MANAJEMEN PESANAN</a>
    <a href="#" class="active">DETAIL PESANAN</a>
    <a href="kategori.php">KATEGORI</a>
    <a href="logout.php">LOGOUT</a>
  </div>

  <div class="right">
    <button class="btn" onclick="window.print()">Cetak PDF</button>
    <a href="logout.php" class="btn">Logout</a>
  </div>
</div>

<h2 style="text-align:center; margin:20px 0;">📋 Detail Semua Pesanan</h2>

<div style="overflow-x: auto;">
<table>
<thead>
<tr>
  <th>ID Order</th>
  <th>Nama</th>
  <th>No Hp</th>
  <th>Produk</th>
  <th>Total Pembayaran</th>
  <th>Bukti Pembayaran</th>
</tr>
</thead>
<tbody>
<?php
$data = $conn->query("SELECT * FROM pesanan ORDER BY id_pesanan DESC");

if($data->num_rows > 0){
  while($row = $data->fetch_assoc()){
?>
<tr>
  <td><?= $row['id_pesanan'] ?></td>
  <td><?= $row['nama'] ?></td>
  <td><?= $row['telepon'] ?></td>
  <td style="text-align:left;"><?= nl2br($row['produk']) ?></td>
  <td>Rp <?= number_format($row['total_bayar'],0,',','.') ?></td>
  <td>
    <?php if($row['bukti'] && file_exists("uploads/".$row['bukti'])): ?>
      <img src="uploads/<?= $row['bukti'] ?>">
    <?php else: ?>
      <span style="color:red;">File tidak ada</span>
    <?php endif; ?>
  </td>
</tr>
<?php 
  }
} else {
  echo "<tr><td colspan='6' style='text-align:center;'>Belum ada data pesanan</td></tr>";
}
?>
</tbody>
</table>
</div>

<script>
// Fungsi cetak otomatis memformat halaman
function cetakPDF() {
  window.print();
}

// Optional: Tambahan untuk menampilkan timestamp saat print
window.onbeforeprint = function() {
  // Bisa tambah elemen timestamp jika perlu
};
</script>

</body>
</html>