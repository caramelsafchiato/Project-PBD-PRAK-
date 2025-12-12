<?php
session_start();
include "koneksi.php";
if (!isset($_SESSION['idrole']) || $_SESSION['idrole'] != 100) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "ID Pengadaan tidak ditemukan.";
    exit;
}
$idpengadaan = intval($_GET['id']);
$current_user_id = $_SESSION['iduser'];


$q_status = mysqli_prepare($conn, "SELECT status FROM pengadaan WHERE idpengadaan = ?");
mysqli_stmt_bind_param($q_status, "i", $idpengadaan);
mysqli_stmt_execute($q_status);
$status_result = mysqli_stmt_get_result($q_status);
$po_header = mysqli_fetch_assoc($status_result);
$po_status = $po_header['status'] ?? 'Batal';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($po_status == 'Proses') {
        
        if ($action == 'add_barang') {
            $idbarang = $_POST['idbarang'];
            $jumlah_baru = $_POST['jumlah'];
            $harga_satuan = $_POST['harga_satuan']; 

            $stmt_cek = mysqli_prepare($conn, "SELECT * FROM detail_pengadaan WHERE idpengadaan = ? AND idbarang = ?");
            mysqli_stmt_bind_param($stmt_cek, "ii", $idpengadaan, $idbarang);
            mysqli_stmt_execute($stmt_cek);
            $result_cek = mysqli_stmt_get_result($stmt_cek);

            if (mysqli_num_rows($result_cek) > 0) {
                $existing_row = mysqli_fetch_assoc($result_cek);
                $iddetail_pengadaan = $existing_row['iddetail_pengadaan'];
                $jumlah_lama = $existing_row['jumlah'];
                
                $jumlah_total_baru = $jumlah_lama + $jumlah_baru;
                $sub_total_baru = $jumlah_total_baru * $harga_satuan; 
                
                $stmt_update = mysqli_prepare($conn, "UPDATE detail_pengadaan SET jumlah = ?, sub_total = ? WHERE iddetail_pengadaan = ?");
                mysqli_stmt_bind_param($stmt_update, "iii", $jumlah_total_baru, $sub_total_baru, $iddetail_pengadaan);
                mysqli_stmt_execute($stmt_update);
                
            } else {
                $sub_total = $jumlah_baru * $harga_satuan; 

                $stmt_insert = mysqli_prepare($conn, "INSERT INTO detail_pengadaan (idbarang, idpengadaan, jumlah, harga_satuan, sub_total) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt_insert, "iiiii", $idbarang, $idpengadaan, $jumlah_baru, $harga_satuan, $sub_total);
                mysqli_stmt_execute($stmt_insert);
            }

        } else if ($action == 'delete_barang') {
            $iddetail_pengadaan = $_POST['iddetail_pengadaan'];
            $stmt = mysqli_prepare($conn, "DELETE FROM detail_pengadaan WHERE iddetail_pengadaan = ?");
            mysqli_stmt_bind_param($stmt, "i", $iddetail_pengadaan);
            mysqli_stmt_execute($stmt);
            
        } 
        
        
    }
    
    header("Location: detail_pengadaan_superadmin.php?id=" . $idpengadaan);
    exit;
}


$q_header_view = mysqli_prepare($conn, "SELECT * FROM view_pengadaan_superadmin WHERE idpengadaan = ?");
mysqli_stmt_bind_param($q_header_view, "i", $idpengadaan);
mysqli_stmt_execute($q_header_view);
$header_result = mysqli_stmt_get_result($q_header_view);
$header = mysqli_fetch_assoc($header_result);

if (!$header) {
    echo "Data pengadaan tidak ditemukan.";
    exit;
}

$q_detail = mysqli_prepare($conn, 
    "SELECT dp.*, b.nama as nama_barang 
     FROM detail_pengadaan dp 
     JOIN barang b ON dp.idbarang = b.idbarang 
     WHERE dp.idpengadaan = ?
     ORDER BY dp.iddetail_pengadaan ASC"
);
mysqli_stmt_bind_param($q_detail, "i", $idpengadaan);
mysqli_stmt_execute($q_detail);
$detail_result = mysqli_stmt_get_result($q_detail);

$barangList = mysqli_query($conn, "SELECT idbarang, nama, harga FROM barang WHERE status = 1");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengadaan - Super Admin</title>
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
        .container {padding: 40px; max-width: 1000px; margin: auto;}
        h2 {text-align: center;color: #0077b6;}
        
        .header-info { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 30px; display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .header-info div { font-size: 16px; }
        .header-info div strong { color: #333; display: block; margin-bottom: 5px; }
        .header-info div span { color: #555; }
        .header-info .total { font-size: 1.2em; font-weight: bold; color: #1a1a1a; }
        .header-info .total span { color: #2ecc71; }
        
        table {width: 100%;border-collapse: collapse;background: white;border-radius: 10px;overflow: hidden; margin-top: 20px;}
        th, td {padding: 12px;text-align: left; border-bottom: 1px solid #eee;}
        th {background: linear-gradient(90deg, #36d1dc, #5b86e5);color: white; text-align: center;}
        td { text-align: center; }
        tr:nth-child(even) {background: #f9f9f9;}
        
        .form-tambah { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .form-tambah h3 { text-align: center; color: #0077b6; margin-top: 0; }
        .form-grid { display: grid; grid-template-columns: 3fr 1fr 1fr 1fr; gap: 15px; align-items: flex-end; }
        .form-grid label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px;}
        input, select {width:100%;padding:10px;border:1px solid #ccc;border-radius:6px;box-sizing: border-box;}
        button {background: #2ecc71;color:white;padding:10px 15px;border:none;border-radius:6px;font-weight:bold;width:100%; cursor: pointer;}
        .btn-del {background: #e74c3c; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 12px;}
        
        .back-btn {display: inline-block;margin-top: 20px;background: #95a5a6;
            color: white;padding: 10px 18px;border-radius: 6px;text-decoration: none;font-weight: bold;}
    </style>
</head>
<body>

<header>
    Detail Pengadaan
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
    <h2>Detail Pengadaan (ID: <?= htmlspecialchars($idpengadaan) ?>)</h2>

    <!-- INFO HEADER -->
    <div class="header-info">
        <div><strong>Vendor:</strong> <span><?= htmlspecialchars($header['nama_vendor']) ?></span></div>
        <div><strong>Tanggal Buat:</strong> <span><?= htmlspecialchars($header['timestamp']) ?></span></div>
        <div><strong>Dibuat Oleh:</strong> <span><?= htmlspecialchars($header['dibuat_oleh']) ?></span></div>
        <div><strong>Status:</strong> <span><?= htmlspecialchars($header['status']) ?></span></div>
        <div class="total">Subtotal: <span>Rp <?= number_format($header['subtotal_nilai'], 0, ',', '.') ?></span></div>
        <div class="total">PPN (10%): <span>Rp <?= number_format($header['ppn'], 0, ',', '.') ?></span></div>
        <div class="total" style="grid-column: 1 / -1; text-align: center; font-size: 1.4em;">Total Nilai: <span style="font-size: 1.2em;">Rp <?= number_format($header['total_nilai'], 0, ',', '.') ?></span></div>
    </div>
    
    
    <?php if ($header['status'] == 'Proses'): ?>
    
        <div class="form-tambah">
            <h3>➕ Tambah Barang ke Pengadaan</h3>
            <form method="POST">
                <input type="hidden" name="action" value="add_barang">
                <div class="form-grid">
                    <div>
                        <label>Barang</label>
                        <select name="idbarang" id="idbarang" required onchange="updateHarga()">
                            <option value="">-- Pilih Barang --</option>
                            <?php 
                            while($b = mysqli_fetch_assoc($barangList)) {
                                echo "<option value='{$b['idbarang']}' data-harga='{$b['harga']}'>" . htmlspecialchars($b['nama']) . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div>
                        <label>Harga Satuan</label>
                        <input type="number" name="harga_satuan" id="harga_satuan" required readonly style="background-color: #eee; color: #555;">
                    </div>
                     <div>
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" value="1" min="1" required>
                    </div>
                    <div>
                        <button typeT="submit">💾 Tambah/Update</button>
                    </div>
                </div>
            </form>
        </div>
    
    <?php else: ?>
        <div class="form-tambah" style="background-color: #f8f8f8; text-align: center; padding: 20px;">
            <h3 style="color: #777; margin: 0;">Pengadaan ini sudah <?= htmlspecialchars($header['status']) ?> dan tidak bisa diubah lagi.</h3>
        </div>
    <?php endif; ?>


    <h3>Daftar Barang</h3>
    <table>
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Harga Satuan</th>
                <th>Jumlah</th>
                <th>Sub Total</th>
                <?php if ($header['status'] == 'Proses'): ?>
                    <th>Aksi</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
        <?php
        if (mysqli_num_rows($detail_result) > 0) {
            while ($d = mysqli_fetch_assoc($detail_result)) {
                echo "<tr>
                    <td>" . htmlspecialchars($d['nama_barang']) . "</td>
                    <td>Rp " . number_format($d['harga_satuan'], 0, ',', '.') . "</td>
                    <td>" . number_format($d['jumlah'], 0, ',', '.') . "</td>
                    <td>Rp " . number_format($d['sub_total'], 0, ',', '.') . "</td>";
                
                if ($header['status'] == 'Proses') {
                    echo "<td>
                        <form method='POST' style='display:inline;' onsubmit='return confirm(\"Hapus barang ini?\");'>
                            <input type='hidden' name='action' value='delete_barang'>
                            <input type='hidden' name='iddetail_pengadaan' value='{$d['iddetail_pengadaan']}'>
                            <button type='submit' class='btn-del' style='padding: 5px 10px; font-size: 12px; width: auto;'>Hapus</button>
                        </form>
                    </td>";
                }
                
                echo "</tr>";
            }
        } else {
            $colspan = ($header['status'] == 'Proses') ? 5 : 4;
            echo "<tr><td colspan='{$colspan}'>Belum ada barang yang ditambahkan ke pengadaan ini.</td></tr>";
        }
        ?>
        </tbody>
    </table>
    <div style="text-align:center; margin-top: 30px;">
        <a href="pengadaan_superadmin.php" class="back-btn" style="background: linear-gradient(90deg, #36d1dc, #5b86e5);">⬅ Kembali ke Daftar</a>
    </div>
</div>

<script>
function updateHarga() {
    var select = document.getElementById('idbarang');
    var option = select.options[select.selectedIndex];
    
    var harga = option.getAttribute('data-harga');
    
    if (harga) {
        document.getElementById('harga_satuan').value = harga;
    } else {
        document.getElementById('harga_satuan').value = '';
    }
}
</script>

</body>
</html>