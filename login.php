<?php
session_start();
include "koneksi.php";

$login_error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password_input = $_POST['password']; 

    $stmt = mysqli_prepare($conn, "SELECT * FROM user WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $password_db = $row['password'];
        if (password_verify($password_input, $password_db)) {
            
            $_SESSION['username'] = $row['username'];
            $_SESSION['idrole']   = $row['idrole'];
            $_SESSION['iduser']   = $row['iduser']; 

            switch ($row['idrole']) {
                case 100: header("Location: dashboard_superadmin.php"); break;
                case 101: header("Location: dashboard_admin.php"); break;
                default: $login_error = "Role untuk user ini tidak ditemukan.";
            }
            exit;
            
        } 
        else if ($password_input === $password_db) {
            $new_hash = password_hash($password_input, PASSWORD_DEFAULT);
            $iduser_to_update = $row['iduser'];
            $stmt_update = mysqli_prepare($conn, "UPDATE user SET password = ? WHERE iduser = ?");
            mysqli_stmt_bind_param($stmt_update, "si", $new_hash, $iduser_to_update);
            mysqli_stmt_execute($stmt_update);
            
            $_SESSION['username'] = $row['username'];
            $_SESSION['idrole']   = $row['idrole'];
            $_SESSION['iduser']   = $row['iduser']; 

            switch ($row['idrole']) {
                case 100: header("Location: dashboard_superadmin.php"); break;
                case 101: header("Location: dashboard_admin.php"); break;
                default: $login_error = "Role untuk user ini tidak ditemukan.";
            }
            exit;

        } else {
            $login_error = "Username atau Password salah!";
        }
    } else {
        $login_error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        nav {
            width:100%;
            background:#36d1dc;
            padding:10px 20px;
            box-sizing:border-box;
        }
        nav a {
            color:white;
            text-decoration:none;
            margin-right:15px;
            font-weight:bold;
        }
        nav a:hover {
            text-decoration:underline;
        }
        header {
            background:#5b86e5;
            color:white;
            padding:20px;
            text-align:center;
            font-size:22px;
            font-weight:bold;
            width:100%;
        }
        .card {
            background: white;
            margin-top:50px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 320px;
            text-align: left;
        }
        .card h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
        }
        input[type="text"], 
        input[type="password"], 
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            box-sizing: border-box;
        }
        input[type="text"], 
        input[type="password"] {
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            background: #36d1dc;
            border: none;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        input[type="submit"]:hover {
            background: #2bb2bd;
        }
        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <nav>
        <a href="index.php">🏠 Home</a>
        <a href="about.php">About</a>
    </nav>

    <header> Sistem TOKO MAKMUR JAYA </header>

    <div class="card">
        <h2>Login</h2>
        <?php if (!empty($login_error)) echo "<p class='error'>$login_error</p>"; ?>
        
        <form method="POST" action="">
            <label>Username:</label>
            <input type="text" name="username" required>
            <label>Password:</label>
            <input type="password" name="password" required>
            <input type="submit" value="Login">
        </form>
    </div>
</body>
</html>