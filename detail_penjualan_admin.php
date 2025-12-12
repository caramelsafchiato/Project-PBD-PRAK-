<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['idrole']) || ($_SESSION['idrole'] != 101 && $_SESSION['idrole'] != 100)) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "ID Penjualan tidak ditemukan.";
    exit;
}
$idpenjualan = intval($_GET['id']);
$current_user_id = $_SESSION['iduser'];
$error_message = ""; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add_barang') {
        $idbarang = $_POST['idbarang'];
        $jumlah_diminta = intval($_POST['jumlah']);
        $harga_satuan = $_POST['harga_satuan']; 
        $q_stok = mysqli_prepare($conn, "SELECT stok_akhir FROM view_stok_barang WHERE idbarang = ?");
        mysqli_stmt_bind_param($q_stok, "i", $idbarang);
        mysqli_stmt_execute($q_stok);
        $stok_result = mysqli_stmt_get_result($q_stok);
        $stok_data = mysqli_fetch_assoc($stok_result);
        $stok_sekarang = $stok_data['stok_akhir'] ?? 0;
        
        $stmt_cek = mysqli_prepare($conn, "SELECT * FROM detail_penjualan WHERE penjualan_idpenjualan = ? AND idbarang = ?");
        mysqli_stmt_bind_param($stmt_cek, "ii", $idpenjualan, $idbarang);
        mysqli_stmt_execute($stmt_cek);
        $result_cek = mysqli_stmt_get_result($stmt_cek);
        $existing_row = mysqli_fetch_assoc($result_cek);
        
        $jumlah_total_baru = $jumlah_diminta; 

        if ($jumlah_total_baru > $stok_sekarang) {
            $error_message = "Stok Tidak Cukup! Sisa stok untuk barang ini adalah $stok_sekarang.";
        } else if ($jumlah_total_baru <= 0) {
             $error_message = "Jumlah harus lebih dari 0.";
        } else {
            $sub_total_baru = $jumlah_total_baru * $harga_satuan;
            
            if ($existing_row) {
                $iddetail = $existing_row['iddetail_penjualan'];
                
                $stmt_update = mysqli_prepare($conn, "UPDATE detail_penjualan SET jumlah = ?, subtotal = ? WHERE iddetail_penjualan = ?");
                mysqli_stmt_bind_param($stmt_update, "iii", $jumlah_total_baru, $sub_total_baru, $iddetail);
                mysqli_stmt_execute($stmt_update);
                
            } else {
                $stmt_insert = mysqli_prepare($conn, "INSERT INTO detail_penjualan (penjualan_idpenjualan, idbarang, jumlah, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt_insert, "iiiii", $idpenjualan, $idbarang, $jumlah_total_baru, $harga_satuan, $sub_total_baru);
                mysqli_stmt_execute($stmt_insert);
            }
        }
        
    } else if ($action == 'delete_barang') {
        $iddetail_penjualan = $_POST['iddetail_penjualan'];
        
        $stmt = mysqli_prepare($conn, "DELETE FROM detail_penjualan WHERE iddetail_penjualan = ?");
        mysqli_stmt_bind_param($stmt, "i", $iddetail_penjualan);
        mysqli_stmt_execute($stmt);
    }
    
    if (!empty($error_message)) {
        echo "<script>alert('$error_message'); window.location='detail_penjualan_admin.php?id=$idpenjualan';</script>";
        exit;
    }
    
    header("Location: detail_penjualan_admin.php?id=" . $idpenjualan);
    exit;
}

$q_header = mysqli_prepare($conn, "SELECT * FROM view_penjualan_superadmin WHERE idpenjualan = ?");
mysqli_stmt_bind_param($q_header, "i", $idpenjualan);
mysqli_stmt_execute($q_header);
$header_result = mysqli_stmt_get_result($q_header);
$header = mysqli_fetch_assoc($header_result);

if (!$header) {
    echo "Data penjualan tidak ditemukan.";
    exit;
}

$q_detail = mysqli_prepare($conn, "SELECT * FROM view_detail_penjualan WHERE idpenjualan = ? ORDER BY iddetail_penjualan ASC");
mysqli_stmt_bind_param($q_detail, "i", $idpenjualan);
mysqli_stmt_execute($q_detail);
$detail_result = mysqli_stmt_get_result($q_detail);

$barangList = mysqli_query($conn, 
    "SELECT b.idbarang, b.nama, b.harga, COALESCE(vs.stok_akhir, 0) AS stok_saat_ini
     FROM barang b 
     LEFT JOIN view_stok_barang vs ON b.idbarang = vs.idbarang
     WHERE b.status = 1"
);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Penjualan - Admin</title>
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
    Detail Penjualan (Kasir)
    <a href="logout.php" class="logout">Logout</a>
</header>

<nav>
    <div class="nav-links">
        <a href="master_admin.php" class="nav-btn">📦 Master Data</a>
        <a href="transaksi_admin.php" class="nav-btn" style="background: linear-gradient(90deg, #36d1dc, #5b86e5); color: white;">💼 Transaksi Umum</a>
        <a href="laporan_kartu_stok_admin.php" class="nav-btn">📈 Laporan Kartu Stok</a>
    </div>
    <div class="nav-dashboard">
        <a href="dashboard_admin.php" class="nav-btn">🏠 Dashboard</a>
    </div>
</nav>

<div class="container">
    <h2>Detail Penjualan (ID: <?= htmlspecialchars($idpenjualan) ?>)</h2>

    <div class="header-info">
        <div><strong>Kasir:</strong> <span><?= htmlspecialchars($header['dibuat_oleh']) ?></span></div>
        <div><strong>Tanggal:</strong> <span><?= htmlspecialchars($header['created_at']) ?></span></div>
        <div><strong>Margin Aktif:</strong> <span><?= htmlspecialchars($header['margin']) ?>%</span></div>
        <div class="total">Subtotal: <span>Rp <?= number_format($header['subtotal_nilai'], 0, ',', '.') ?></span></div>
        <div class="total">PPN (10%): <span>Rp <?= number_format($header['ppn'], 0, ',', '.') ?></span></div>
        <div class="total" style="grid-column: 1 / -1; text-align: center; font-size: 1.4em;">Total Nilai: <span style="font-size: 1.2em;">Rp <?= number_format($header['total_nilai'], 0, ',', '.') ?></span></div>
    </div>
    
=    <div class="form-tambah">
        <h3>➕ Tambah Barang</h3>
        <form method="POST">
            <input type="hidden" name="action" value="add_barang">
            <div class="form-grid">
                <div>
                    <label>Barang</label>
                    <select name="idbarang" id="idbarang" required onchange="getHargaJual()">
                        <option value="">-- Pilih Barang --</option>
                        <?php 
                        while($b = mysqli_fetch_assoc($barangList)) {
                            echo "<option value='{$b['idbarang']}'>" . htmlspecialchars($b['nama']) . " (Sisa: {$b['stok_saat_ini']})</option>";
                        }
                        ?>
                    </select>
                </div>
                <div>
                    <label>Harga Satuan (Otomatis)</label>
                    <input type="number" name="harga_satuan" id="harga_satuan" required readonly style="background-color: #eee; color: #555;">
                </div>
                 <div>
                    <label>Jumlah</label>
                    <input type="number" name="jumlah" id="jumlah" value="1" min="1" max="1" required> 
                </div>
                <div>
                    <button type="submit">💾 Tambah/Update</button>
                </div>
            </div>
        </form>
    </div>

    <h3>Keranjang</h3>
    <table>
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Harga Satuan</th>
                <th>Jumlah</th>
                <th>Sub Total</th>
                <th>Aksi</th>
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
                    <td>Rp " . number_format($d['subtotal'], 0, ',', '.') . "</td>
                    <td>
                        <form method='POST' style='display:inline;' onsubmit='return confirm(\"Hapus barang ini dari keranjang?\");'>
                            <input type='hidden' name='action' value='delete_barang'>
                            <input type='hidden' name='iddetail_penjualan' value='{$d['iddetail_penjualan']}'>
                            <button type='submit' class='btn-del' style='padding: 5px 10px; font-size: 12px; width: auto;'>Hapus</button>
                        </form>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>Keranjang masih kosong.</td></tr>";
        }
        ?>
        </tbody>
    </table>
    
    <div style="text-align:center; margin-top: 20px;">
        <a href="penjualan_admin.php" class="back-btn">⬅ Selesai & Kembali ke Daftar</a>
    </div>
</div>

<script>
function getHargaJual() {
    var select = document.getElementById('idbarang');
    var idbarang = select.value;
    
    var inputHarga = document.getElementById('harga_satuan');
    var inputJumlah = document.getElementById('jumlah');
    
    if (idbarang) {
        fetch('get_harga_jual.php?idbarang=' + idbarang)
            .then(response => response.json())
            .then(data => {
                inputHarga.value = data.harga_jual;
                inputJumlah.max = data.stok;
                inputJumlah.value = 1; 
            });
    } else {
        inputHarga.value = '';
        inputJumlah.max = 1;
        inputJumlah.value = 1;
    }
}
</script>

</body>
</html>