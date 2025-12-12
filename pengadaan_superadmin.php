<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['idrole']) || $_SESSION['idrole'] != 100) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah'])) {
    $vendor = $_POST['vendor_idvendor'];
    $user = $_SESSION['iduser'] ?? 400; 
    $status = 'Proses';
    $subtotal = 0;
    $ppn = 0;
    $total = 0;
    
    $stmt = mysqli_prepare($conn, "INSERT INTO pengadaan (vendor_idvendor, user_iduser, subtotal_nilai, ppn, total_nilai, status, timestamp) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    mysqli_stmt_bind_param($stmt, "iiiiis", $vendor, $user, $subtotal, $ppn, $total, $status);
    
    if (mysqli_stmt_execute($stmt)) {
        $new_id = mysqli_insert_id($conn);
        echo "<script>alert('Header Pengadaan (ID: $new_id) berhasil dibuat. Silakan tambahkan barang.');window.location='detail_pengadaan_superadmin.php?id=$new_id';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menambahkan data.');</script>";
    }
}

$result = mysqli_query($conn, "SELECT * FROM view_pengadaan_superadmin ORDER BY timestamp DESC");

$vendorList = mysqli_query($conn, "SELECT idvendor, nama_vendor FROM vendor WHERE status = 1");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pengadaan - Super Admin</title>
    <style>
        body {font-family: Arial, sans-serif;background-color: #f4f8fb;margin: 0;}
        header {background: linear-gradient(90deg, #36d1dc, #5b86e5);color: white;padding: 15px 30px;
            display: flex;justify-content: space-between;align-items: center;font-size: 22px;font-weight: bold;}
        .logout {background: #e74c3c;color: white;padding: 10px 20px;border-radius: 8px;text-decoration: none;font-weight: bold; font-size: 16px;}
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

        .nav-btn {background: white;color: #0077b6;padding: 10px 20px;border-radius: 8px;font-weight: bold;text-decoration: none; box-shadow: 0 2px 5px rgba(0,0,0,0.1);}
        .nav-btn:hover {background: linear-gradient(90deg, #36d1dc, #5b86e5);color: white;}
        .container {padding: 40px;}
        h2 {text-align: center;color: #0077b6;}
        table {width: 100%;border-collapse: collapse;background: white;border-radius: 10px;overflow: hidden;}
        th, td {padding: 12px;text-align: center;}
        th {background: linear-gradient(90deg, #36d1dc, #5b86e5);color: white;}
        tr:nth-child(even) {background: #f9f9f9;}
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
        
        .status { font-weight: bold; padding: 5px 8px; border-radius: 4px; color: white; display: inline-block; min-width: 60px;}
        .status-Proses { background-color: #f39c12; } /* Oranye */
        .status-Selesai { background-color: #2ecc71; } /* Hijau */
        .status-Batal { background-color: #e74c3c; } /* Merah */
        
    </style>
</head>
<body>

<header>
    Data Pengadaan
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
    <h2>📑 Data Pengadaan</h2>
    <a href="#" class="btn add-btn" onclick="openModal()">➕ Buat Pengadaan Baru</a>

    <table>
        <thead>
            <tr>
                <th>ID Pengadaan</th>
                <th>Tanggal</th>
                <th>Vendor</th>
                <th>Dibuat Oleh</th>
                <th>Subtotal</th>
                <th>PPN</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($r = mysqli_fetch_assoc($result)) {
                
                $status_class = "status-" . $r['status']; 
                $status_text = "<span class='status {$status_class}'>" . htmlspecialchars($r['status']) . "</span>";
                $tombol_aksi = "";
                
                if ($r['status'] == 'Proses') {
                    $tombol_aksi = "<a href='detail_pengadaan_superadmin.php?id={$r['idpengadaan']}' class='btn detail-btn'>✏️ Tambah Barang</a>";
                } else {
                    $tombol_aksi = "<a href='detail_pengadaan_superadmin.php?id={$r['idpengadaan']}' class='btn detail-btn' style='background-color:#95a5a6;'>Lihat Detail</a>";
                }
                
                echo "<tr>
                    <td>{$r['idpengadaan']}</td>
                    <td>{$r['timestamp']}</td>
                    <td>{$r['nama_vendor']}</td>
                    <td>{$r['dibuat_oleh']}</td>
                    <!-- INI KOLOM YANG ANDA CARI -->
                    <td>Rp " . number_format($r['subtotal_nilai'], 0, ',', '.') . "</td>
                    <td>Rp " . number_format($r['ppn'], 0, ',', '.') . "</td>
                    <!-- ------------------------ -->
                    <td>Rp " . number_format($r['total_nilai'], 0, ',', '.') . "</td>
                    <td>{$status_text}</td>
                    <td>{$tombol_aksi}</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='9'>Belum ada data pengadaan.</td></tr>";
        }
        ?>
        </tbody>
    </table>

    <div style="text-align:center;">
        <a href="transaksi_superadmin.php" class="back-btn">⬅ Kembali</a>
    </div>
</div>

<div id="modalTambah" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3 style="color:#0077b6;text-align:center;">➕ Buat Pengadaan Baru</h3>
        <form method="POST">
            <label>Vendor</label>
            <select name="vendor_idvendor" required>
                <option value="">-- Pilih Vendor --</option>
                <?php while($v = mysqli_fetch_assoc($vendorList)) { ?>
                    <option value="<?= $v['idvendor'] ?>"><?= $v['nama_vendor'] ?></option>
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