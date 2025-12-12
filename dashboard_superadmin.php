<?php
session_start();
// cek role
if (!isset($_SESSION['idrole']) || $_SESSION['idrole'] != 100) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Super Admin</title>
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
            padding: 14px 0;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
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

        .container {
            padding: 40px;
            text-align: center;
        }

        .card {
            background: #fff;
            padding: 30px;
            margin: 20px auto;
            border-radius: 10px;
            max-width: 600px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .card h2 {
            color: #0077b6;
        }

        
    .logout {
        background: #e74c3c;
        color: white;
        padding: 8px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        transition: all 0.3s ease;
    }

    .logout:hover {
        background: #c0392b;
    }
    </style>
</head>
<body>

    <header>
        Dashboard Super Admin
        <a href="logout.php" class="logout">Logout</a>
    </header> 

    <nav>
        <a href="master_superadmin.php" class="nav-btn">📦 Master Data</a>
        <a href="transaksi_superadmin.php" class="nav-btn">💼 Transaksi Umum</a>
        <a href="laporan_kartu_stok_superadmin.php" class="nav-btn">📈 Laporan Kartu Stok</a>
    </nav>

    <div class="container">
        <div class="card">
            <h2>Selamat Datang, Super Admin!</h2>
            <p>Anda memiliki akses penuh ke seluruh sistem.  
            Silakan pilih menu di atas untuk mengelola data master atau transaksi umum.</p>
        </div>
    </div>

</body>
</html>
