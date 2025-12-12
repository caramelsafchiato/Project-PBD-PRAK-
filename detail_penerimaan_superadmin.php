<?php
session_start();
include "koneksi.php";
if (!isset($_SESSION['idrole']) || $_SESSION['idrole'] != 100) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "ID Penerimaan tidak ditemukan.";
    exit;
}
$idpenerimaan = intval($_GET['id']);
$current_user_id = $_SESSION['iduser'];

$error_message = "";

$q_header = mysqli_prepare($conn, "SELECT * FROM view_penerimaan_superadmin WHERE idpenerimaan = ?");
mysqli_stmt_bind_param($q_header, "i", $idpenerimaan);
mysqli_stmt_execute($q_header);
$header_result = mysqli_stmt_get_result($q_header);
$header = mysqli_fetch_assoc($header_result);

if (!$header) {
    echo "Data penerimaan tidak ditemukan.";
    exit;
}
$idpengadaan_terkait = $header['idpengadaan'];

$q_status = mysqli_prepare($conn, "SELECT status FROM pengadaan WHERE idpengadaan = ?");
mysqli_stmt_bind_param($q_status, "i", $idpengadaan_terkait);
mysqli_stmt_execute($q_status);
$status_result = mysqli_stmt_get_result($q_status);
$po_header = mysqli_fetch_assoc($status_result);
$po_status = $po_header['status'] ?? 'Batal'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'selesaikan_po') {
        $id_po_to_close = $_POST['idpengadaan_terkait'];
        $stmt = mysqli_prepare($conn, "UPDATE pengadaan SET status = 'Selesai' WHERE idpengadaan = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_po_to_close);
        mysqli_stmt_execute($stmt);
        
    } 
    else if ($po_status == 'Proses') {
        
        if ($action == 'add_barang') {
            $idbarang = $_POST['idbarang'];
            $jumlah_terima = intval($_POST['jumlah_terima']);
            $harga_satuan = $_POST['harga_satuan']; 

            $q_cek_sisa = mysqli_prepare($conn, 
                "SELECT 
                    dp.jumlah AS qty_ordered,
                    COALESCE((
                        SELECT SUM(dpn.jumlah_terima)
                        FROM detail_penerimaan dpn
                        JOIN penerimaan pn ON dpn.idpenerimaan = pn.idpenerimaan
                        WHERE pn.idpengadaan = dp.idpengadaan
                        AND dpn.barang_idbarang = dp.idbarang
                    ), 0) AS qty_already_received
                 FROM detail_pengadaan dp
                 WHERE dp.idpengadaan = ? AND dp.idbarang = ?"
            );
            mysqli_stmt_bind_param($q_cek_sisa, "ii", $idpengadaan_terkait, $idbarang);
            mysqli_stmt_execute($q_cek_sisa);
            $cek_result = mysqli_stmt_get_result($q_cek_sisa);
            $cek_data = mysqli_fetch_assoc($cek_result);

            $qty_ordered = $cek_data['qty_ordered'] ?? 0;
            $qty_already_received = $cek_data['qty_already_received'] ?? 0;
            $qty_remaining = $qty_ordered - $qty_already_received;

            if ($jumlah_terima <= 0) {
                $error_message = "Jumlah terima harus lebih dari 0.";
            } else if ($jumlah_terima > $qty_remaining) {
                $error_message = "Gagal! Anda mencoba menerima $jumlah_terima, tapi sisa di PO hanya $qty_remaining.";
            } else {
                $sub_total_terima = $jumlah_terima * $harga_satuan; 
                $stmt = mysqli_prepare($conn, "INSERT INTO detail_penerimaan (idpenerimaan, barang_idbarang, jumlah_terima, harga_satuan_terima, sub_total_terima) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "iiiii", $idpenerimaan, $idbarang, $jumlah_terima, $harga_satuan, $sub_total_terima);
                mysqli_stmt_execute($stmt);
            }
            
        } else if ($action == 'delete_barang') {
            $iddetail_penerimaan = $_POST['iddetail_penerimaan'];
            $stmt = mysqli_prepare($conn, "DELETE FROM detail_penerimaan WHERE iddetail_penerimaan = ?");
            mysqli_stmt_bind_param($stmt, "i", $iddetail_penerimaan);
            mysqli_stmt_execute($stmt);
        }
        
    } 

    if (!empty($error_message)) {
        echo "<script>alert('$error_message'); window.location='detail_penerimaan_superadmin.php?id=$idpenerimaan';</script>";
        exit;
    }
    header("Location: detail_penerimaan_superadmin.php?id=" . $idpenerimaan);
    exit;
}

$q_header = mysqli_prepare($conn, "SELECT * FROM view_penerimaan_superadmin WHERE idpenerimaan = ?");
mysqli_stmt_bind_param($q_header, "i", $idpenerimaan);
mysqli_stmt_execute($q_header);
$header_result = mysqli_stmt_get_result($q_header);
$header = mysqli_fetch_assoc($header_result);
$idpengadaan_terkait = $header['idpengadaan'];

$q_status = mysqli_prepare($conn, "SELECT status FROM pengadaan WHERE idpengadaan = ?");
mysqli_stmt_bind_param($q_status, "i", $idpengadaan_terkait);
mysqli_stmt_execute($q_status);
$status_result = mysqli_stmt_get_result($q_status);
$po_header = mysqli_fetch_assoc($status_result);
$po_status = $po_header['status'] ?? 'Batal'; 

$q_detail_diterima = mysqli_prepare($conn, "SELECT * FROM view_detail_penerimaan WHERE idpenerimaan = ? ORDER BY iddetail_penerimaan ASC");
mysqli_stmt_bind_param($q_detail_diterima, "i", $idpenerimaan);
mysqli_stmt_execute($q_detail_diterima);
$detail_diterima_result = mysqli_stmt_get_result($q_detail_diterima);

$q_detail_po = mysqli_prepare($conn, 
    "SELECT dp.*, b.nama as nama_barang 
     FROM detail_pengadaan dp 
     JOIN barang b ON dp.idbarang = b.idbarang 
     WHERE dp.idpengadaan = ?
     ORDER BY dp.iddetail_pengadaan ASC"
);
mysqli_stmt_bind_param($q_detail_po, "i", $idpengadaan_terkait);
mysqli_stmt_execute($q_detail_po);
$detail_po_result = mysqli_stmt_get_result($q_detail_po);

$q_dropdown = mysqli_prepare($conn, 
    "SELECT 
        dp.idbarang,
        dp.harga_satuan,
        b.nama as nama_barang,
        dp.jumlah AS qty_ordered,
        COALESCE((
            SELECT SUM(dpn.jumlah_terima)
            FROM detail_penerimaan dpn
            JOIN penerimaan pn ON dpn.idpenerimaan = pn.idpenerimaan
            WHERE pn.idpengadaan = dp.idpengadaan
            AND dpn.barang_idbarang = dp.idbarang
        ), 0) AS qty_already_received
     FROM detail_pengadaan dp
     JOIN barang b ON dp.idbarang = b.idbarang 
     WHERE dp.idpengadaan = ? 
     HAVING qty_ordered > qty_already_received
     ORDER BY b.nama ASC"
);
mysqli_stmt_bind_param($q_dropdown, "i", $idpengadaan_terkait);
mysqli_stmt_execute($q_dropdown);
$dropdown_result = mysqli_stmt_get_result($q_dropdown);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Penerimaan - Super Admin</title>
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
        .container {padding: 40px; max-width: 1200px; margin: auto;}
        h2 {text-align: center;color: #0077b6;}
        
        .header-info { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .header-info div { font-size: 16px; margin-bottom: 10px; }
        .header-info div strong { color: #333; }
        .header-info div span { color: #555; }
        
        .layout-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        
        table {width: 100%;border-collapse: collapse;background: white;border-radius: 10px;overflow: hidden; margin-top: 10px;}
        th, td {padding: 12px;text-align: left; border-bottom: 1px solid #eee;}
        th {background: linear-gradient(90deg, #36d1dc, #5b86e5);color: white; text-align: center;}
        td { text-align: center; }
        
        .form-tambah { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .form-tambah h3 { text-align: center; color: #0077b6; margin-top: 0; }
        .form-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 15px; align-items: flex-end; }
        .form-grid label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px;}
        input, select {width:100%;padding:10px;border:1px solid #ccc;border-radius:6px;box-sizing: border-box;}
        button {background: #2ecc71;color:white;padding:10px 15px;border:none;border-radius:6px;font-weight:bold;width:100%; cursor: pointer;}
        .btn-del {background: #e74c3c; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 12px;}
        .btn-selesai {background: #2ecc71; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 12px;}

        .back-btn {display: inline-block;margin-top: 20px;background: linear-gradient(90deg, #36d1dc, #5b86e5);
            color: white;padding: 10px 18px;border-radius: 6px;text-decoration: none;font-weight: bold;}
    </style>
</head>
<body>

<header>
    Detail Penerimaan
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
    <h2>Detail Penerimaan (ID: <?= htmlspecialchars($idpenerimaan) ?>)</h2>

    <!-- INFO HEADER -->
    <div class="header-info">
        <div><strong>ID Pengadaan Terkait (PO):</strong> <span><?= htmlspecialchars($header['idpengadaan']) ?></span></div>
        <div><strong>Vendor:</strong> <span><?= htmlspecialchars($header['nama_vendor']) ?></span></div>
        <div><strong>Tanggal Terima:</strong> <span><?= htmlspecialchars($header['created_at']) ?></span></div>
        <div><strong>Diterima Oleh:</strong> <span><?= htmlspecialchars($header['diterima_oleh']) ?></span></div>

        <!-- --- TOMBOL BARU ANDA (LOGIKA DIPERBAIKI) --- -->
        <div>
            <strong>Status PO Saat Ini:</strong> 
            <span>
                <?php 
                    if ($po_status == 'Proses') {
                        echo "<span style='color: #f39c12; font-weight: bold;'>$po_status</span>";
                    } else {
                        echo "<span style='color: #2ecc71; font-weight: bold;'>$po_status</span>";
                    }
                ?>
            </span>
            
            <?php if ($po_status == 'Proses'): ?>
                <form method="POST" action="" style="display:inline; margin-left: 10px;">
                    <input type="hidden" name="action" value="selesaikan_po">
                    <input type="hidden" name="idpengadaan_terkait" value="<?= $idpengadaan_terkait ?>">
                    <button type="submit" class="btn-selesai" style="background-color: #2ecc71; width: auto;" onclick="return confirm('Anda yakin ingin menandai PO ini sebagai Selesai?')">
                        Tandai PO Selesai
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="layout-grid">
        
        <div>
            <?php if ($po_status == 'Proses'): ?>
            <div class="form-tambah">
                <h3>✔️ Catat Barang Diterima</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="add_barang">
                    <div class="form-grid">
                        <div>
                            <label>Barang (dari PO)</label>
                            <select name="idbarang" id="idbarang" required onchange="updateHargaPO()">
                                <option value="">-- Pilih Barang (Sisa) --</option>
                                <?php 
                                while($po = mysqli_fetch_assoc($dropdown_result)) {
                                    $qty_remaining = $po['qty_ordered'] - $po['qty_already_received'];
                                    echo "<option value='{$po['idbarang']}' data-harga='{$po['harga_satuan']}' data-sisa='{$qty_remaining}'>" 
                                         . htmlspecialchars($po['nama_barang']) . " (Sisa: {$qty_remaining})</option>";
                                }
                                ?>
                            </select>
                            <input type="hidden" name="harga_satuan" id="harga_satuan_po">
                        </div>
                         <div>
                            <label>Jumlah Diterima</label>
                            <input type="number" name="jumlah_terima" id="jumlah_terima" value="1" min="1" max="1" required>
                        </div>
                    </div>
                    <button type="submit" style="margin-top: 15px;">💾 Catat Penerimaan</button>
                </form>
            </div>
            <?php else: ?>
             <div class="form-tambah" style="background-color: #f8f8f8; text-align: center; padding: 20px;">
                <h3 style="color: #777; margin: 0;">PO ini sudah <?= htmlspecialchars($po_status) ?>. Tidak bisa menerima barang lagi.</h3>
            </div>
            <?php endif; ?>

            <h3 style="margin-top: 30px;">Barang yang SUDAH Diterima (di BAP ini)</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah Diterima</th>
                        <th>Sub Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if (mysqli_num_rows($detail_diterima_result) > 0) {
                    while ($d = mysqli_fetch_assoc($detail_diterima_result)) {
                        echo "<tr>
                            <td>" . htmlspecialchars($d['nama_barang']) . "</td>
                            <td>Rp " . number_format($d['harga_satuan_terima'], 0, ',', '.') . "</td>
                            <td>" . number_format($d['jumlah_terima'], 0, ',', '.') . "</td>
                            <td>Rp " . number_format($d['sub_total_terima'], 0, ',', '.') . "</td>
                            <td>";
                        
                        if ($po_status == 'Proses') {
                            echo "<form method='POST' style='display:inline;' onsubmit='return confirm(\"Hapus barang ini dari penerimaan?\");'>
                                    <input type='hidden' name='action' value='delete_barang'>
                                    <input type='hidden' name='iddetail_penerimaan' value='{$d['iddetail_penerimaan']}'>
                                    <button type='submit' class='btn-del' style='padding: 5px 10px; font-size: 12px; width: auto;'>Hapus</button>
                                </form>";
                        } else {
                            echo "Terkunci";
                        }
                        
                        echo "</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>Belum ada barang yang dicatat untuk penerimaan ini.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
        
        <div>
            <h3 style="margin-top: 0;">Barang Sesuai PO (ID: <?= htmlspecialchars($idpengadaan_terkait) ?>)</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th>Harga Satuan (PO)</th>
                        <th>Jumlah (PO)</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if (mysqli_num_rows($detail_po_result) > 0) {
                    mysqli_data_seek($detail_po_result, 0); 
                    while ($po = mysqli_fetch_assoc($detail_po_result)) {
                        echo "<tr>
                            <td>" . htmlspecialchars($po['nama_barang']) . "</td>
                            <td>Rp " . number_format($po['harga_satuan'], 0, ',', '.') . "</td>
                            <td>" . number_format($po['jumlah'], 0, ',', '.') . "</td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>Tidak ada barang di PO ini.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
        
    </div>
    
    <div style="text-align:center; margin-top: 30px;">
        <a href="penerimaan_superadmin.php" class="back-btn">⬅ Kembali ke Daftar Penerimaan</a>
    </div>
</div>

<script>
function updateHargaPO() {
    var select = document.getElementById('idbarang');
    var option = select.options[select.selectedIndex];
    
    var harga = option.getAttribute('data-harga');
    
    var sisa = option.getAttribute('data-sisa');
    
    var inputJumlah = document.getElementById('jumlah_terima');
    var inputHarga = document.getElementById('harga_satuan_po');

    if (harga && sisa) {
        inputHarga.value = harga;
        inputJumlah.max = sisa; 
        inputJumlah.value = 1; 
    } else {
        inputHarga.value = '';
        inputJumlah.max = 1;
        inputJumlah.value = 1;
    }
}

document.addEventListener('DOMContentLoaded', updateHargaPO);
</script>

</body>
</html>