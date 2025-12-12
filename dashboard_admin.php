<?php
session_start();
if (!isset($_SESSION['idrole']) || $_SESSION['idrole'] != 101) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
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
        .nav-btn.active {
            background: linear-gradient(90deg, #36d1dc, #5b86e5);
            color: white;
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
        Dashboard Admin 
        <a href="logout.php" class="logout">Logout</a>
    </header>
    <nav>
        <div class="nav-links">
            <a href="transaksi_admin.php" class="nav-btn">💼 Transaksi Umum</a>
            <a href="laporan_kartu_stok_admin.php" class="nav-btn">📈 Laporan Kartu Stok</a>
        </div>

        <div class="nav-dashboard">
            <a href="dashboard_admin.php" class="nav-btn active">🏠 Dashboard</a>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <h2>Selamat Datang, <?= htmlspecialchars($username) ?>!</h2>
            <p>Anda dapat mengelola transaksi dan melihat laporan.
            Silakan pilih menu di atas untuk memulai.</p>
        </div>
    </div>
</body>
</html>