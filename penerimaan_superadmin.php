<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['idrole']) || $_SESSION['idrole'] != 100) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah'])) {
    $idpengadaan = $_POST['idpengadaan'];
    $iduser = $_SESSION['iduser'] ?? 400;     
    $status = 'S';
    $stmt = mysqli_prepare($conn, "INSERT INTO penerimaan (idpengadaan, iduser, status, created_at) VALUES (?, ?, ?, NOW())");
    mysqli_stmt_bind_param($stmt, "iis", $idpengadaan, $iduser, $status);
    
    if (mysqli_stmt_execute($stmt)) {
        $new_id = mysqli_insert_id($conn);
        echo "<script>alert('Header Penerimaan (ID: $new_id) berhasil dibuat. Silakan masukkan barang yang diterima.');window.location='detail_penerimaan_superadmin.php?id=$new_id';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menambahkan data.');</script>";
    }
}

$result = mysqli_query($conn, "SELECT * FROM view_penerimaan_superadmin ORDER BY created_at DESC");
$pengadaanList = mysqli_query($conn, "SELECT idpengadaan, CONCAT('ID: ', idpengadaan, ' - Vendor: ', v.nama_vendor) AS Pilihan 
                                     FROM pengadaan p 
                                     JOIN vendor v ON p.vendor_idvendor = v.idvendor 
                                     WHERE p.status = 'Proses'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Penerimaan - Super Admin</title>
<style>
body{font-family:Arial;background:#f4f8fb;margin:0}
header{background:linear-gradient(90deg,#36d1dc,#5b86e5);color:white;padding:15px 30px;
display:flex;justify-content:space-between;align-items:center;font-size:22px;font-weight:bold}
.logout{background: #e74c3c;color: white;padding: 10px 20px;border-radius: 8px;text-decoration: none;font-weight: bold; font-size: 16px;}
.logout:hover { background: #c0392b; }

nav {
    background: #eef2f3;
    padding: 14px 30px;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative; 
}
.nav-links {
    display: flex;
    justify-content: center;
    gap: 40px;
}
.nav-dashboard {
    position: absolute; 
    right: 30px;
    top: 50%;
    transform: translateY(-50%);
}

.nav-btn{background:white;color:#0077b6;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:bold; box-shadow: 0 2px 5px rgba(0,0,0,0.1);}
.nav-btn:hover{background:linear-gradient(90deg,#36d1dc,#5b86e5);color:white}
.container{padding:40px}
h2{text-align:center;color:#0077b6}
table{width:100%;border-collapse:collapse;background:white;border-radius:10px;overflow:hidden}
th,td{padding:12px;text-align:center}
th{background:linear-gradient(90deg,#36d1dc,#5b86e5);color:white}
tr:nth-child(even){background:#f9f9f9}
tr:hover {background: #eaf4ff;}
.btn {padding: 8px 14px;border-radius: 6px;text-decoration: none;font-weight: bold;}
.detail-btn {background: #0077b6;color: white;}
.add-btn {background: #2ecc71;color: white;margin-bottom: 20px;display:inline-block;}
.back-btn {display: inline-block;margin-top: 20px;background: linear-gradient(90deg, #36d1dc, #5b86e5);
    color: white;padding: 10px 18px;border-radius: 6px;text-decoration: none;font-weight: bold;}
.modal {display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);justify-content:center;align-items:center;}
.modal-content {background:white;padding:30px;border-radius:10px;width:450px;position:relative;}
.close {position:absolute;right:15px;top:10px;font-size:20px;cursor:pointer;}
input, select {width:100%;padding:10px;margin-top:5px;border:1px solid #ccc;border-radius:6px;box-sizing: border-box;} 
button {margin-top:15px;background:linear-gradient(90deg,#36d1dc,#5b86e5);color:white;padding:10px;border:none;border-radius:6px;font-weight:bold;width:100%; cursor: pointer;}
</style>
</head>
<body>

<header>
Data Penerimaan
<a href="logout.php" class="logout">Logout</a>
</header>

<nav>
    <div class="nav-links">
        <a href="master_superadmin.php" class="nav-btn">📦 Master Data</a>
        <a href="transaksi_superadmin.php" class="nav-btn" style="background: linear-gradient(90deg, #36d1dc, #5b86e5); color: white;">💼 Transaksi Umum</a>
        <a href="laporan_kartu_stok_superadmin.php" class="nav-btn">📈 Laporan Kartu Stok</a>
    </div>
    <div class="nav-dashboard">
        <a href="dashboard_superadmin.php" class="nav-btn">🏠 Dashboard</a>
    </div>
</nav>

<div class="container">
<h2>📦 Data Penerimaan</h2>
<a href="#" class="btn add-btn" onclick="openModal()">➕ Buat Penerimaan Baru</a>
<table>
<thead><tr><th>ID Penerimaan</th><th>Tanggal</th><th>ID Pengadaan</th><th>Vendor</th><th>Diterima Oleh</th><th>Status</th><th>Aksi</th></tr></thead>
<tbody>
<?php
if(mysqli_num_rows($result)>0){
    while($d=mysqli_fetch_assoc($result)){
        echo "<tr>
            <td>{$d['idpenerimaan']}</td>
            <td>{$d['created_at']}</td>
            <td>{$d['idpengadaan']}</td>
            <td>{$d['nama_vendor']}</td>
            <td>{$d['diterima_oleh']}</td>
            <td>{$d['status']}</td>
            <td><a href='detail_penerimaan_superadmin.php?id={$d['idpenerimaan']}' class='btn detail-btn'>✏️ Detail Barang</a></td>
        </tr>";
    }
}else{
    echo "<tr><td colspan='7'>Belum ada data penerimaan.</td></tr>";
}
?>
</tbody>
</table>
<div style="text-align:center;margin-top:20px;">
<a href="transaksi_superadmin.php" class="nav-btn">⬅ Kembali</a>
</div>
</div>

<div id="modalTambah" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3 style="color:#0077b6;text-align:center;">➕ Buat Penerimaan Baru</h3>
        <form method="POST">
            <label>Pilih ID Pengadaan (PO) yang akan diterima:</label>
            <select name="idpengadaan" required>
                <option value="">-- Pilih Pengadaan (PO) --</option>
                <?php while($p = mysqli_fetch_assoc($pengadaanList)) { ?>
                    <option value="<?= $p['idpengadaan'] ?>"><?= htmlspecialchars($p['Pilihan']) ?></option>
                <?php } ?>
            </select>
            
            <button type="submit" name="tambah">💾 Buat & Lanjut Tambah Barang</button>
        </form>
    </div>
</div>

<script>
function openModal() {
    document.getElementById('modalTambah').style.display = 'flex';
}
function closeModal() {
    document.getElementById('modalTambah').style.display = 'none';
}
</script>

</body>
</html>