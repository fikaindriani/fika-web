<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin-login.php");
    exit;
}

// koneksi database
$conn = mysqli_connect("localhost", "root", "", "db_kue");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ambil username
$username = trim($_SESSION['admin']);

// ambil data admin
$data = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
$admin = mysqli_fetch_assoc($data);

// ================== STATISTIK DASHBOARD ==================

// total produk
$qProduk = mysqli_query($conn, "SELECT COUNT(*) as total FROM produk");
$totalProduk = mysqli_fetch_assoc($qProduk)['total'] ?? 0;

// total pesanan
$qPesanan = mysqli_query($conn, "SELECT COUNT(*) as total FROM pesanan");
$totalPesanan = mysqli_fetch_assoc($qPesanan)['total'] ?? 0;

// total user
$qUser = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$totalUser = mysqli_fetch_assoc($qUser)['total'] ?? 0;

// total pendapatan (PAKAI SUBTOTAL ✅)
$qUang = mysqli_query($conn, "SELECT SUM(total) as total FROM detail_pesanan");
$totalUang = mysqli_fetch_assoc($qUang)['total'] ?? 0;

// ================== UPLOAD FOTO ==================
if (isset($_POST['upload'])) {

    if (!empty($_FILES['foto']['name'])) {

        $namaFile = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        $error = $_FILES['foto']['error'];

        if ($error === 0) {

            $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif'];

            if (in_array($ext, $allowed)) {

                $namaBaru = time() . '.' . $ext;
                $folder = "uploads/" . $namaBaru;

                if (!is_dir("uploads")) {
                    mkdir("uploads", 0777, true);
                }

                if (move_uploaded_file($tmp, $folder)) {

                    mysqli_query($conn, "UPDATE admin SET foto='$namaBaru' WHERE username='$username'");

                    header("Location: dashboard-admin.php");
                    exit;

                } else {
                    echo "<script>alert('Gagal upload');</script>";
                }

            } else {
                echo "<script>alert('Format harus jpg/png');</script>";
            }

        } else {
            echo "<script>alert('Error upload');</script>";
        }

    } else {
        echo "<script>alert('Pilih file dulu');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    display: flex;
}

/* SIDEBAR */
.sidebar {
    width: 230px;
    background: linear-gradient(180deg, #e9b4b4, #f8dede);
    height: 100vh;
    padding: 20px;
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
}

.profile {
    text-align: center;
}

.profile img {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid white;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

.profile h4 {
    margin: 10px 0;
}

.profile input {
    margin-top: 8px;
    font-size: 12px;
}

.profile button {
    margin-top: 5px;
    padding: 6px 12px;
    border: none;
    background: #ff8fa3;
    color: white;
    border-radius: 10px;
    cursor: pointer;
}

.profile button:hover {
    background: #ff6b81;
}

/* MENU */
.menu {
    margin-top: 25px;
}

.menu a {
    display: block;
    padding: 12px;
    margin: 8px 0;
    text-decoration: none;
    color: black;
    background: white;
    border-radius: 12px;
    text-align: center;
}

.menu a:hover {
    background: #ffd6d6;
}

/* MAIN */
.main {
    flex: 1;
    background: url('https://images.unsplash.com/photo-1542826438-2c1c7a7f1c9c') no-repeat center;
    background-size: cover;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

/* JUDUL */
.main h2 {
    background: rgba(255,255,255,0.85);
    padding: 10px 25px;
    border-radius: 15px;
}

/* CARD */
.cards {
    display: flex;
    gap: 25px;
    margin-top: 30px;
}

.card {
    background: rgba(255, 182, 193, 0.9);
    padding: 25px;
    border-radius: 20px;
    width: 170px;
    text-align: center;
    font-weight: bold;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
</style>
</head>

<body>

<div class="sidebar">
    <div class="profile">

        <?php
        $foto = !empty($admin['foto']) ? $admin['foto'] : 'default.png';
        if (!file_exists("uploads/" . $foto)) {
            $foto = "default.png";
        }
        ?>

        <img src="uploads/<?php echo $foto; ?>?t=<?php echo time(); ?>">

        <h4><?php echo $_SESSION['admin']; ?></h4>

        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="foto" required>
            <br>
            <button type="submit" name="upload">Ganti Foto</button>
        </form>

    </div>

    <div class="menu">
        <a href="dashboard-admin.php">Dashboard</a>
        <a href="produk.php">Manajemen Produk</a>
        <a href="pesanan.php">Manajemen Pesanan</a>
        <a href="detail_pesanan.php">Detail Pesanan</a>
        <a href="kategori.php">Kategori</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="main">
    <h2>Selamat datang, <?php echo $_SESSION['admin']; ?> 🎉</h2>

    <div class="cards">
        <div class="card">Total produk<br><?php echo $totalProduk; ?></div>
        <div class="card">Total pesanan<br><?php echo $totalPesanan; ?></div>
        <div class="card">Total pelanggan<br><?php echo $totalUser; ?></div>
        <div class="card">Total pendapatan<br>Rp. <?php echo number_format($totalUang, 0, ',', '.'); ?></div>
    </div>
</div>

</body>
</html>