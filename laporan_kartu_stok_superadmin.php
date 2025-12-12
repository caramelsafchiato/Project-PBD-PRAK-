<?php
session_start();
include "koneksi.php";


if (!isset($_SESSION['idrole']) || ($_SESSION['idrole'] != 100 && $_SESSION['idrole'] != 101)) {
    header("Location: login.php");
    exit;
}

$dashboard_file = ($_SESSION['idrole'] == 100) ? 'dashboard_superadmin.php' : 'dashboard_admin.php';
$master_file = ($_SESSION['idrole'] == 100) ? 'master_superadmin.php' : 'master_admin.php';
$transaksi_file = ($_SESSION['idrole'] == 100) ? 'transaksi_superadmin.php' : 'transaksi_admin.php';

$activeTab = $_GET['tab'] ?? 'stok_akhir';

$result_data = null;
if ($activeTab == 'stok_akhir') {
    $result_data = mysqli_query($conn, "SELECT * FROM view_stok_barang ORDER BY nama ASC");
} else if ($activeTab == 'masuk') {
    $result_data = mysqli_query($conn, 
        "SELECT k.*, b.nama as nama_barang 
         FROM kartu_stok k 
         JOIN barang b ON k.idbarang = b.idbarang 
         WHERE k.masuk > 0 
         ORDER BY k.created_at DESC"
    );
} else if ($activeTab == 'keluar') {
    $result_data = mysqli_query($conn, 
        "SELECT k.*, b.nama as nama_barang 
         FROM kartu_stok k 
         JOIN barang b ON k.idbarang = b.idbarang 
         WHERE k.keluar > 0 
         ORDER BY k.created_at DESC"
    );
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kartu Stok</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f8fb;
            margin: 0;
            padding: 0;
        }

        header {
            background: linear-gradient(90deg, #36d1dc, #5b86e5);
            color: #fff;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 22px;
            font-weight: bold;
        }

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
        .nav-btn {
            background: white;
            color: #0077b6;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .nav-btn:hover {
            background: linear-gradient(90deg, #36d1dc, #5b86e5);
            color: white;
            box-shadow: 0 3px 8px rgba(0,0,0,0.2);
        }

        
        .container {padding: 40px; max-width: 1000px; margin: auto;}
        h2 {text-align: center;color: #0077b6;}
        
        .sub-nav {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
        }
        .sub-nav a {
            background: #fff;
            color: #0077b6;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .sub-nav a:hover {
            background-color: #f0f0f0;
        }
        .sub-nav a.active {
            background: linear-gradient(90deg, #36d1dc, #5b86e5);
            color: white;
            box-shadow: 0 3px 8px rgba(0,0,0,0.2);
        }
        

        table {width: 100%;border-collapse: collapse;background: white;border-radius: 10px;overflow: hidden; margin-top: 20px;}
        th, td {padding: 12px;text-align: center; border-bottom: 1px solid #eee;}
        th {background: linear-gradient(90deg, #36d1dc, #5b86e5);color: white;}
        tr:nth-child(even) {background: #f9f9f9;}
        tr:hover {background: #eaf4ff;}

        .logout {
            background: #e74c3c;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.3s ease;
            border: none; 
        }
        .logout:hover {
            background: #c0392b;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
    </style>
</head>
<body>

    <header>
        Laporan Kartu Stok
        <a href="logout.php" class="logout">Logout</a>
    </header>

    <nav>
        <div class="nav-links">
            <a href="<?= $master_file ?>" class="nav-btn">📦 Master Data</a>
            <a href="<?= $transaksi_file ?>" class="nav-btn">💼 Transaksi Umum</a>
            <a href="laporan_kartu_stok_superadmin.php" class="nav-btn" style="background: linear-gradient(90deg, #36d1dc, #5b86e5); color: white;">📈 Laporan Kartu Stok</a>
        </div>
        <div class="nav-dashboard">
            <a href="<?= $dashboard_file ?>" class="nav-btn">🏠 Dashboard</a>
        </div>
    </nav>

    <div class="container">
        
        <h2>Laporan Kartu Stok</h2>
        
        <div class="sub-nav">
            <a href="?tab=stok_akhir" class="nav-btn <?php if($activeTab == 'stok_akhir') echo 'active'; ?>">Stok Akhir</a>
            <a href="?tab=masuk" class="nav-btn <?php if($activeTab == 'masuk') echo 'active'; ?>">Riwayat Barang Masuk</a>
            <a href="?tab=keluar" class="nav-btn <?php if($activeTab == 'keluar') echo 'active'; ?>">Riwayat Barang Keluar</a>
        </div>
        
        
        <?php if ($activeTab == 'stok_akhir'): ?>
            <h3>Stok Akhir (Semua Barang)</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID Barang</th>
                        <th>Nama Barang</th>
                        <th>Stok Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result_data && mysqli_num_rows($result_data) > 0) {
                        while ($barang = mysqli_fetch_assoc($result_data)) {
                            echo "<tr>
                                <td>{$barang['idbarang']}</td>
                                <td style='text-align:left; padding-left: 20px;'>" . htmlspecialchars($barang['nama']) . "</td>
                                <td style='font-weight:bold;'>{$barang['stok_akhir']}</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3'>Belum ada data barang.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        <?php elseif ($activeTab == 'masuk'): ?>
            <h3>Riwayat Barang Masuk</h3>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Barang</th>
                        <th>Jenis Transaksi</th>
                        <th>ID Transaksi</th>
                        <th>Masuk</th>
                        <th>Stok Saat Itu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result_data && mysqli_num_rows($result_data) > 0) {
                        while ($row = mysqli_fetch_assoc($result_data)) {
                            $jenis_trans = 'Penerimaan (Beli)'; // 'B'
                            if ($row['jenis_transaksi'] == 'L') {
                                $jenis_trans = 'Batal Jual (Retur Konsumen)';
                            }
                            
                            echo "<tr>
                                <td>{$row['created_at']}</td>
                                <td style='text-align:left; padding-left: 20px;'>" . htmlspecialchars($row['nama_barang']) . "</td>
                                <td>{$jenis_trans}</td>
                                <td>{$row['idtransaksi']}</td>
                                <td style='color:green; font-weight:bold;'>+{$row['masuk']}</td>
                                <td style='font-weight:bold;'>{$row['stock']}</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>Belum ada riwayat barang masuk.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        <?php elseif ($activeTab == 'keluar'): ?>
            <h3>Riwayat Barang Keluar</h3>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Barang</th>
                        <th>Jenis Transaksi</th>
                        <th>ID Transaksi</th>
                        <th>Keluar</th>
                        <th>Stok Saat Itu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result_data && mysqli_num_rows($result_data) > 0) {
                        while ($row = mysqli_fetch_assoc($result_data)) {
                            $jenis_trans = 'Penjualan'; // 'J'
                            if ($row['jenis_transaksi'] == 'R') {
                                $jenis_trans = 'Retur (ke Vendor)';
                            }
                            
                            echo "<tr>
                                <td>{$row['created_at']}</td>
                                <td style='text-align:left; padding-left: 20px;'>" . htmlspecialchars($row['nama_barang']) . "</td>
                                <td>{$jenis_trans}</td>
                                <td>{$row['idtransaksi']}</td>
                                <td style='color:red; font-weight:bold;'>-{$row['keluar']}</td>
                                <td style='font-weight:bold;'>{$row['stock']}</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>Belum ada riwayat barang keluar.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        <?php endif; ?>
        
    </div>

</body>
</html>