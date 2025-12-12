<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['idrole']) || ($_SESSION['idrole'] != 101 && $_SESSION['idrole'] != 100)) {
    header("Location: login.php");
    exit;
}
$current_user_id = $_SESSION['iduser'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_penjualan'])) {
    
    $q_margin = mysqli_query($conn, "SELECT idmargin_penjualan FROM margin_penjualan WHERE status = 1 ORDER BY idmargin_penjualan DESC LIMIT 1");
    if (mysqli_num_rows($q_margin) == 0) {
        echo "<script>alert('Gagal, tidak ada Margin Penjualan yang aktif. Hubungi Super Admin.'); window.location='penjualan_admin.php';</script>";
        exit;
    }
    $margin_data = mysqli_fetch_assoc($q_margin);
    $idmargin_aktif = $margin_data['idmargin_penjualan'];
    $stmt = mysqli_prepare($conn, "INSERT INTO penjualan (iduser, idmargin_penjualan, subtotal_nilai, ppn, total_nilai) VALUES (?, ?, 0, 0, 0)");
    mysqli_stmt_bind_param($stmt, "ii", $current_user_id, $idmargin_aktif);
    
    if (mysqli_stmt_execute($stmt)) {
        $new_id = mysqli_insert_id($conn);
        header("Location: detail_penjualan_admin.php?id=$new_id");
        exit;
    } else {
        echo "<script>alert('Gagal membuat header penjualan.');</script>";
    }
}

$result = mysqli_query($conn, "SELECT * FROM view_penjualan_superadmin ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Penjualan - Superadmin</title>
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
        .btn {padding: 8px 14px;border-radius: 6px;text-decoration: none;font-weight: bold; border: none; cursor: pointer;}
        .detail-btn {background: #0077b6;color: white;}
        .add-btn {background: #2ecc71;color: white;margin-bottom: 20px;display:inline-block; font-size: 14px;}
        .back-btn {display: inline-block;margin-top: 20px;background: linear-gradient(90deg, #36d1dc, #5b86e5);
            color: white;padding: 10px 18px;border-radius: 6px;text-decoration: none;font-weight: bold;}
    </style>
</head>
<body>

<header>
    Data Penjualan - Superadmin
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
    <h2>🧾 Data Penjualan</h2>
    
    <form method="POST" style="display:inline-block; margin-bottom: 20px;">
        <button type="submit" name="tambah_penjualan" class="btn add-btn">➕ Buat Penjualan Baru</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID Penjualan</th>
                <th>Tanggal</th>
                <th>Dibuat Oleh</th>
                <th>Margin (%)</th>
                <th>Subtotal</th>
                <th>PPN</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($r = mysqli_fetch_assoc($result)) {
                echo "<tr>
                    <td>{$r['idpenjualan']}</td>
                    <td>{$r['created_at']}</td>
                    <td>{$r['dibuat_oleh']}</td>
                    <td>{$r['margin']}%</td>
                    <td>Rp " . number_format($r['subtotal_nilai'], 0, ',', '.') . "</td>
                    <td>Rp " . number_format($r['ppn'], 0, ',', '.') . "</td>
                    <td>Rp " . number_format($r['total_nilai'], 0, ',', '.') . "</td>
                    <td><a href='detail_penjualan_superadmin.php?id={$r['idpenjualan']}' class='btn detail-btn'>Lihat Detail</a></td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='8'>Belum ada data penjualan.</td></tr>";
        }
        ?>
        </tbody>
    </table>

    <div style="text-align:center;">
        <a href="transaksi_superadmin.php" class="back-btn">⬅ Kembali</a>
    </div>
</div>
</body>
</html>