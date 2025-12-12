<?php
session_start(); 
include "koneksi.php"; 

if (!isset($_SESSION['idrole']) || $_SESSION['idrole'] != 100) {
    header("Location: login.php");
    exit;
}

$current_user_id = $_SESSION['iduser'] ?? 400; 

if($_SERVER['REQUEST_METHOD']=="POST"){
    $table = $_POST['table'];
    $action = $_POST['action'];
    
    switch($table){
        case "role":
            $id = $_POST['idrole'] ?? null;
            $nama = $_POST['nama_role'] ?? '';
            
            if($action=="add") {
                $stmt = mysqli_prepare($conn, "INSERT INTO role(nama_role) VALUES(?)");
                mysqli_stmt_bind_param($stmt, "s", $nama);
                mysqli_stmt_execute($stmt);
            } 
            else if($action=="delete") {
                $stmt = mysqli_prepare($conn, "DELETE FROM role WHERE idrole=?");
                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);
            }
            break;
            
        case "user":
            $id = $_POST['iduser'] ?? null;
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? ''; 
            $idrole = $_POST['idrole'] ?? 0;
            
            if($action=="add") {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = mysqli_prepare($conn,"INSERT INTO user(username,password,idrole) VALUES(?,?,?)");
                mysqli_stmt_bind_param($stmt, "ssi", $username, $hashed_password, $idrole);
                mysqli_stmt_execute($stmt);
            }
            else if($action=="edit") {
                if(!empty($password)) {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = mysqli_prepare($conn,"UPDATE user SET username=?, password=?, idrole=? WHERE iduser=?");
                    mysqli_stmt_bind_param($stmt, "ssii", $username, $hashed_password, $idrole, $id);
                } else {
                    $stmt = mysqli_prepare($conn,"UPDATE user SET username=?, idrole=? WHERE iduser=?");
                    mysqli_stmt_bind_param($stmt, "sii", $username, $idrole, $id);
                }
                mysqli_stmt_execute($stmt);
            }
            else if($action=="delete") {
                $stmt = mysqli_prepare($conn,"DELETE FROM user WHERE iduser=?");
                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);
            }
            break;
            
        case "vendor":
            $id = $_POST['idvendor'] ?? null;
            $nama = $_POST['nama_vendor'] ?? '';
            $badan = $_POST['badan_hukum'] ?? 'P';
            $status = $_POST['status'] ?? 1;
            
            if($action=="add") {
                $stmt = mysqli_prepare($conn,"INSERT INTO vendor(nama_vendor,badan_hukum,status) VALUES(?,?,?)");
                mysqli_stmt_bind_param($stmt, "ssi", $nama, $badan, $status);
                mysqli_stmt_execute($stmt);
            }
            else if($action=="edit") {
                $stmt = mysqli_prepare($conn,"UPDATE vendor SET nama_vendor=?, badan_hukum=?, status=? WHERE idvendor=?");
                mysqli_stmt_bind_param($stmt, "ssii", $nama, $badan, $status, $id);
                mysqli_stmt_execute($stmt);
            }
            else if($action=="delete") {
                $stmt = mysqli_prepare($conn,"DELETE FROM vendor WHERE idvendor=?");
                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);
            }
            break;
            
        case "satuan":
            $id = $_POST['idsatuan'] ?? null;
            $nama = $_POST['nama_satuan'] ?? '';
            $status = $_POST['status'] ?? 1;
            
            if($action=="add") {
                $stmt = mysqli_prepare($conn,"INSERT INTO satuan(nama_satuan,status) VALUES(?,?)");
                mysqli_stmt_bind_param($stmt, "si", $nama, $status);
                mysqli_stmt_execute($stmt);
            }
            else if($action=="edit") {
                $stmt = mysqli_prepare($conn,"UPDATE satuan SET nama_satuan=?, status=? WHERE idsatuan=?");
                mysqli_stmt_bind_param($stmt, "sii", $nama, $status, $id);
                mysqli_stmt_execute($stmt);
            }
            else if($action=="delete") {
                $stmt = mysqli_prepare($conn,"DELETE FROM satuan WHERE idsatuan=?");
                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);
            }
            break;
            
        case "barang":
            $id = $_POST['idbarang'] ?? null;
            $jenis = $_POST['jenis'] ?? 'B';
            $nama = $_POST['nama'] ?? '';
            $idsatuan = $_POST['idsatuan'] ?? 1;
            $status = $_POST['status'] ?? 1;
            $harga = $_POST['harga'] ?? 0;
            
            if($action=="add") {
                $stmt = mysqli_prepare($conn,"INSERT INTO barang(jenis,nama,idsatuan,status,harga) VALUES(?,?,?,?,?)");
                mysqli_stmt_bind_param($stmt, "ssiii", $jenis, $nama, $idsatuan, $status, $harga);
                mysqli_stmt_execute($stmt);
            }
            else if($action=="edit") {
                $stmt = mysqli_prepare($conn,"UPDATE barang SET jenis=?,nama=?,idsatuan=?,status=?,harga=? WHERE idbarang=?");
                mysqli_stmt_bind_param($stmt, "ssiiii", $jenis, $nama, $idsatuan, $status, $harga, $id);
                mysqli_stmt_execute($stmt);
            }
            else if($action=="delete") {
                $stmt = mysqli_prepare($conn,"DELETE FROM barang WHERE idbarang=?");
                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);
            }
            break;
        
        case "margin_penjualan":
            if($action=="add") {
                $presen = $_POST['presen'] ?? 0;
                $iduser = $current_user_id; 
                $stmt = mysqli_prepare($conn, "CALL proc_tambah_margin_penjualan(?, ?)");
                mysqli_stmt_bind_param($stmt, "di", $presen, $iduser); 
                mysqli_stmt_execute($stmt);
            }
            break;
    }
    
    $current_tab = $_POST['current_tab'] ?? 'role';
    $status_filter_redirect = $_POST['status_filter_on_submit'] ?? '1'; // Default ke 1
    header("Location: ?tab=" . $current_tab . "&status_filter=" . $status_filter_redirect);
    exit;
}

$activeTab = $_GET['tab'] ?? 'role';
$status_filter = $_GET['status_filter'] ?? '1'; 

$roles = mysqli_query($conn,"SELECT * FROM role");
$users = mysqli_query($conn,"SELECT * FROM view_user_superadmin");

$vendor_sql = "SELECT * FROM view_vendor_superadmin";
if ($status_filter == '1') { 
    $vendor_sql .= " WHERE status_code = 1"; 
} 
$vendors = mysqli_query($conn, $vendor_sql);

$satuan_sql = "SELECT * FROM view_satuan_superadmin";
if ($status_filter == '1') { 
    $satuan_sql .= " WHERE status_code = 1"; 
}
$satuans = mysqli_query($conn, $satuan_sql);

$barang_sql = "SELECT * FROM view_barang_superadmin";
if ($status_filter == '1') { 
    $barang_sql .= " WHERE status_code = 1"; 
}
$barangs = mysqli_query($conn, $barang_sql);

$margin_sql = "SELECT * FROM view_margin_penjualan"; 
if ($status_filter == '1') { 
    $margin_sql .= " WHERE status_code = 1"; 
}
$margin_sql .= " ORDER BY idmargin_penjualan DESC"; 
$margins = mysqli_query($conn, $margin_sql);

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Superadmin Master</title>
<style>
body { font-family: Arial,sans-serif; margin:0; background:#f9f9f9;}
header { 
    background:linear-gradient(90deg,#36d1dc,#5b86e5); 
    color:white; 
    padding:15px 30px; 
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
    gap: 20px; 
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


.container { padding:20px;}
table { border-collapse: collapse; width:100%; background:white; margin-top:10px;}
table, th, td { border:1px solid #ccc;}
th, td { padding:8px; text-align:left;}
form { margin-top:20px; background:white; padding:15px; border-radius:8px;}
input, select { padding:6px; margin:4px; border:1px solid #aaa; border-radius:4px;}

input:disabled { background: #eee; color: #777; }
.btn { padding:6px 12px; border:none; color:white; border-radius:4px; cursor:pointer;}
.btn-add { background:#36d1dc; }
.btn-edit { background:#5b86e5; }
.btn-del { background:#e74c3c; }
.filter-form { 
    margin-top: 0; 
    margin-bottom: 15px; 
    background: #fff; 
    padding: 10px; 
    border-radius: 8px;
    border: 1px solid #eee;
}
</style>
</head>
<body>
<header>
    Superadmin Master Data
    <a href="logout.php" class="logout">Logout</a>
</header>

<nav>
    <div class="nav-links">
        <a href="?tab=role&status_filter=<?=$status_filter?>" class="nav-btn <?=$activeTab=='role'?'active':''?>">Role</a>
        <a href="?tab=user&status_filter=<?=$status_filter?>" class="nav-btn <?=$activeTab=='user'?'active':''?>">User</a>
        <a href="?tab=vendor&status_filter=<?=$status_filter?>" class="nav-btn <?=$activeTab=='vendor'?'active':''?>">Vendor</a>
        <a href="?tab=satuan&status_filter=<?=$status_filter?>" class="nav-btn <?=$activeTab=='satuan'?'active':''?>">Satuan</a>
        <a href="?tab=barang&status_filter=<?=$status_filter?>" class="nav-btn <?=$activeTab=='barang'?'active':''?>">Barang</a>
        <a href="?tab=margin&status_filter=<?=$status_filter?>" class="nav-btn <?=$activeTab=='margin'?'active':''?>">Margin</a>
    </div>
    <div class="nav-dashboard">
        <a href="dashboard_superadmin.php" class="nav-btn">🏠 Dashboard</a>
    </div>
</nav>


<div class="container">

<?php if($activeTab=="role"): ?>
<h2>Master Role</h2>
<table>
<tr><th>ID</th><th>Nama Role</th><th>Aksi</th></tr>
<?php while($r=mysqli_fetch_assoc($roles)): ?>
<tr>
<td><?= $r['idrole'] ?></td>
<td><?= $r['nama_role'] ?></td>
<td>
<form method="POST" style="display:inline">
<input type="hidden" name="table" value="role">
<input type="hidden" name="action" value="delete">
<input type="hidden" name="idrole" value="<?= $r['idrole'] ?>">
<input type="hidden" name="current_tab" value="role"> 
<input type="hidden" name="status_filter_on_submit" value="<?=$status_filter?>">
<button class="btn btn-del" onclick="return confirm('Hapus role?')">Hapus</button>
</form>
</td>
</tr>
<?php endwhile; ?>
</table>
<form method="POST">
<h3>Tambah Role</h3>
<input type="hidden" name="table" value="role">
<input type="hidden" name="action" value="add">
<input type="hidden" name="current_tab" value="role"> 
<input type="hidden" name="status_filter_on_submit" value="<?=$status_filter?>">
<input type="text" name="nama_role" placeholder="Nama Role" required>
<button class="btn btn-add">Simpan</button>
</form>
<?php endif; ?>

<?php if($activeTab=="user"): ?>
<h2>Master User</h2>
<table>
<tr><th>ID</th><th>Username</th><th>Role</th><th>Aksi</th></tr>
<?php while($u=mysqli_fetch_assoc($users)): ?>
<tr>
<td><?= $u['iduser'] ?></td>
<td><?= $u['username'] ?></td>
<td><?= $u['nama_role'] ?></td>
<td>
<button class="btn btn-edit" onclick="editUser('<?= $u['iduser'] ?>','<?= htmlspecialchars($u['username'], ENT_QUOTES) ?>','<?= htmlspecialchars($u['nama_role'], ENT_QUOTES) ?>')">Edit</button>
<form method="POST" style="display:inline">
<input type="hidden" name="table" value="user">
<input type="hidden" name="action" value="delete">
<input type="hidden" name="iduser" value="<?= $u['iduser'] ?>">
<input type="hidden" name="current_tab" value="user"> 
<input type="hidden" name="status_filter_on_submit" value="<?=$status_filter?>">
<button class="btn btn-del" onclick="return confirm('Hapus user?')">Hapus</button>
</form>
</td>
</tr>
<?php endwhile; ?>
</table>
<form method="POST" id="formUser">
<h3 id="formUserTitle">Tambah / Edit User</h3>
<input type="hidden" name="table" value="user">
<input type="hidden" name="action" value="add" id="actionUser">
<input type="hidden" name="iduser" id="idUser">
<input type="hidden" name="current_tab" value="user"> 
<input type="hidden" name="status_filter_on_submit" value="<?=$status_filter?>">
<input type="text" name="username" id="usernameUser" placeholder="Username" required>
<input type="password" name="password" id="passwordUser" placeholder="Password (kosongkan jika tidak diubah)" required>
<select name="idrole" id="idroleUser" required>
<?php
mysqli_data_seek($roles, 0); 
while($r2=mysqli_fetch_assoc($roles)){
    echo "<option value='{$r2['idrole']}'>{$r2['nama_role']}</option>";
}
?>
</select>
<button class="btn btn-add">Simpan</button>
<button type="button" class="btn" style="background:#aaa;" onclick="cancelEditUser()">Batal</button>
</form>
<script>
function editUser(id,username,nama_role){
    document.getElementById('formUserTitle').innerText = 'Edit User';
    document.getElementById('idUser').value=id;
    document.getElementById('usernameUser').value=username;
    document.getElementById('passwordUser').value=''; 
    document.getElementById('passwordUser').required=false; // Tidak wajib saat edit
    let sel = document.getElementById('idroleUser');
    for(let i=0;i<sel.options.length;i++){
        if(sel.options[i].text==nama_role){
            sel.selectedIndex=i; break;
        }
    }
    document.getElementById('actionUser').value='edit';
}
function cancelEditUser(){
    document.getElementById('formUserTitle').innerText = 'Tambah User';
    document.getElementById('idUser').value='';
    document.getElementById('usernameUser').value='';
    document.getElementById('passwordUser').value='';
    document.getElementById('passwordUser').required=true; // Wajib lagi saat add
    document.getElementById('idroleUser').selectedIndex=0;
    document.getElementById('actionUser').value='add';
}
</script>
<?php endif; ?>

<?php if($activeTab=="vendor"): ?>
<h2>Master Vendor</h2>
<form method="GET" class="filter-form">
    <input type="hidden" name="tab" value="vendor">
    <label for="status_filter_vendor">Filter Status:</label>
    <select name="status_filter" id="status_filter_vendor" onchange="this.form.submit()">
        <option value="1" <?= ($status_filter == '1' ? 'selected' : '') ?>>Aktif</option>
        <option value="all" <?= ($status_filter == 'all' ? 'selected' : '') ?>>Semua Status</option>
    </select>
</form>
<table>
<tr><th>ID</th><th>Nama Vendor</th><th>Badan Hukum</th><th>Status</th><th>Aksi</th></tr>
<?php while($v=mysqli_fetch_assoc($vendors)): ?>
<tr>
<td><?= $v['idvendor'] ?></td>
<td><?= $v['nama_vendor'] ?></td>
<td><?= $v['badan_hukum'] ?></td>
<td><?= $v['status'] ?></td>
<td>
<button class="btn btn-edit" onclick="editVendor('<?= $v['idvendor'] ?>','<?= htmlspecialchars($v['nama_vendor'], ENT_QUOTES) ?>','<?= $v['badan_hukum'] ?>','<?= $v['status_code'] ?>')">Edit</button>
<form method="POST" style="display:inline">
<input type="hidden" name="table" value="vendor">
<input type="hidden" name="action" value="delete">
<input type="hidden" name="idvendor" value="<?= $v['idvendor'] ?>">
<input type="hidden" name="current_tab" value="vendor"> 
<input type="hidden" name="status_filter_on_submit" value="<?=$status_filter?>">
<button class="btn btn-del" onclick="return confirm('Hapus vendor?')">Hapus</button>
</form>
</td>
</tr>
<?php endwhile; ?>
</table>
<form method="POST" id="formVendor">
<h3 id="formVendorTitle">Tambah / Edit Vendor</h3>
<input type="hidden" name="table" value="vendor">
<input type="hidden" name="action" value="add" id="actionVendor">
<input type="hidden" name="idvendor" id="idVendor">
<input type="hidden" name="current_tab" value="vendor"> 
<input type="hidden" name="status_filter_on_submit" value="<?=$status_filter?>">
<input type="text" name="nama_vendor" id="namaVendor" placeholder="Nama Vendor" required>
<select name="badan_hukum" id="badanHukumVendor" required>
<option value="P">PT</option>
<option value="C">CV</option>
<option value="F">Firma</option>
<option value="Y">Yayasan</option>
</select>
<select name="status" id="statusVendor" required>
<option value="1">Aktif</option>
<option value="0">Tidak Aktif</option>
</select>
<button class="btn btn-add">Simpan</button>
<button type="button" class="btn" style="background:#aaa;" onclick="cancelEditVendor()">Batal</button>
</form>
<script>
function editVendor(id,nama,badan,status_code){
    document.getElementById('formVendorTitle').innerText = 'Edit Vendor';
    document.getElementById('idVendor').value=id;
    document.getElementById('namaVendor').value=nama;
    document.getElementById('badanHukumVendor').value=badan;
    document.getElementById('statusVendor').value = status_code; 
    document.getElementById('actionVendor').value='edit';
}
function cancelEditVendor(){
    document.getElementById('formVendorTitle').innerText = 'Tambah Vendor';
    document.getElementById('idVendor').value='';
    document.getElementById('namaVendor').value='';
    document.getElementById('badanHukumVendor').selectedIndex=0;
    document.getElementById('statusVendor').value=1;
    document.getElementById('actionVendor').value='add';
}
</script>
<?php endif; ?>

<?php if($activeTab=="satuan"): ?>
<h2>Master Satuan</h2>
<form method="GET" class="filter-form">
    <input type="hidden" name="tab" value="satuan">
    <label for="status_filter_satuan">Filter Status:</label>
    <select name="status_filter" id="status_filter_satuan" onchange="this.form.submit()">
        <option value="1" <?= ($status_filter == '1' ? 'selected' : '') ?>>Aktif</option>
        <option value="all" <?= ($status_filter == 'all' ? 'selected' : '') ?>>Semua Status</option>
    </select>
</form>
<table>
<tr><th>ID</th><th>Nama Satuan</th><th>Status</th><th>Aksi</th></tr>
<?php while($s=mysqli_fetch_assoc($satuans)): ?>
<tr>
<td><?= $s['idsatuan'] ?></td>
<td><?= $s['nama_satuan'] ?></td>
<td><?= $s['status'] ?></td>
<td>
<button class="btn btn-edit" onclick="editSatuan('<?= $s['idsatuan'] ?>','<?= htmlspecialchars($s['nama_satuan'], ENT_QUOTES) ?>','<?= $s['status_code'] ?>')">Edit</button>
<form method="POST" style="display:inline">
<input type="hidden" name="table" value="satuan">
<input type="hidden" name="action" value="delete">
<input type="hidden" name="idsatuan" value="<?= $s['idsatuan'] ?>">
<input type="hidden" name="current_tab" value="satuan"> 
<input type="hidden" name="status_filter_on_submit" value="<?=$status_filter?>">
<button class="btn btn-del" onclick="return confirm('Hapus satuan?')">Hapus</button>
</form>
</td>
</tr>
<?php endwhile; ?>
</table>
<form method="POST" id="formSatuan">
<h3 id="formSatuanTitle">Tambah / Edit Satuan</h3>
<input type="hidden" name="table" value="satuan">
<input type="hidden" name="action" value="add" id="actionSatuan">
<input type="hidden" name="idsatuan" id="idSatuan">
<input type="hidden" name="current_tab" value="satuan"> 
<input type="hidden" name="status_filter_on_submit" value="<?=$status_filter?>">
<input type="text" name="nama_satuan" id="namaSatuan" placeholder="Nama Satuan" required>
<select name="status" id="statusSatuan" required>
<option value="1">Aktif</option>
<option value="0">Tidak Aktif</option>
</select>
<button class="btn btn-add">Simpan</button>
<button type="button" class="btn" style="background:#aaa;" onclick="cancelEditSatuan()">Batal</button>
</form>
<script>
function editSatuan(id,nama,status_code){
    document.getElementById('formSatuanTitle').innerText = 'Edit Satuan';
    document.getElementById('idSatuan').value=id;
    document.getElementById('namaSatuan').value=nama;
    document.getElementById('statusSatuan').value = status_code; 
    document.getElementById('actionSatuan').value='edit';
}
function cancelEditSatuan(){
    document.getElementById('formSatuanTitle').innerText = 'Tambah Satuan';
    document.getElementById('idSatuan').value='';
    document.getElementById('namaSatuan').value='';
    document.getElementById('statusSatuan').value=1;
    document.getElementById('actionSatuan').value='add';
}
</script>
<?php endif; ?>

<?php if($activeTab=="barang"): ?>
<h2>Master Barang</h2>
<form method="GET" class="filter-form">
    <input type="hidden" name="tab" value="barang">
    <label for="status_filter_barang">Filter Status:</label>
    <select name="status_filter" id="status_filter_barang" onchange="this.form.submit()">
        <option value="1" <?= ($status_filter == '1' ? 'selected' : '') ?>>Aktif</option>
        <option value="all" <?= ($status_filter == 'all' ? 'selected' : '') ?>>Semua Status</option>
    </select>
</form>
<table>
<tr><th>ID</th><th>Jenis</th><th>Nama</th><th>Satuan</th><th>Status</th><th>Harga</th><th>Aksi</th></tr>
<?php while($b=mysqli_fetch_assoc($barangs)): ?>
<tr>
<td><?= $b['idbarang'] ?></td>
<td><?= $b['jenis'] ?></td>
<td><?= $b['nama'] ?></td>
<td><?= $b['nama_satuan'] ?></td>
<td><?= $b['status'] ?></td>
<td><?= $b['harga'] ?></td>
<td>
<button class="btn btn-edit"
onclick="editBarang(
    '<?= htmlspecialchars($b['idbarang'], ENT_QUOTES) ?>',
    '<?= htmlspecialchars($b['jenis'], ENT_QUOTES) ?>',
    '<?= htmlspecialchars($b['nama'], ENT_QUOTES) ?>',
    '<?= htmlspecialchars($b['idsatuan'] ?? '', ENT_QUOTES) ?>', 
    '<?= htmlspecialchars($b['status_code'], ENT_QUOTES) ?>',
    '<?= htmlspecialchars($b['harga'], ENT_QUOTES) ?>'
)">
    Edit
</button>
<form method="POST" style="display:inline">
<input type="hidden" name="table" value="barang">
<input type="hidden" name="action" value="delete">
<input type="hidden" name="idbarang" value="<?= $b['idbarang'] ?>">
<input type="hidden" name="current_tab" value="barang"> 
<input type="hidden" name="status_filter_on_submit" value="<?=$status_filter?>">
<button class="btn btn-del" onclick="return confirm('Hapus barang?')">Hapus</button>
</form>
</td>
</tr>
<?php endwhile; ?>
</table>
<form method="POST" id="formBarang">
<h3 id="formBarangTitle">Tambah / Edit Barang</h3>
<input type="hidden" name="table" value="barang">
<input type="hidden" name="action" value="add" id="actionBarang">
<input type="hidden" name="idbarang" id="idBarang">
<input type="hidden" name="current_tab" value="barang"> 
<input type="hidden" name="status_filter_on_submit" value="<?=$status_filter?>">
<select name="jenis" id="jenisBarang" required>
<option value="B">Bahan</option>
<option value="J">Jasa</option>
</select>
<input type="text" name="nama" id="namaBarang" placeholder="Nama Barang" required>
<select name="idsatuan" id="idsatuanBarang" required>
<option value="" disabled selected>-- Pilih Satuan --</option>
<?php
$satuans2 = mysqli_query($conn,"SELECT * FROM satuan WHERE status = 1");
while($s2=mysqli_fetch_assoc($satuans2)){
     echo "<option value='{$s2['idsatuan']}'>{$s2['nama_satuan']}</option>";
}
?>
</select>
<select name="status" id="statusBarang" required>
<option value="1">Aktif</option>
<option value="0">Tidak Aktif</option>
</select>
<input type="number" name="harga" id="hargaBarang" placeholder="Harga" required>
<button class="btn btn-add">Simpan</button>
<button type="button" class="btn" style="background:#aaa;" onclick="cancelEditBarang()">Batal</button>
</form>
<script>
function editBarang(id,jenis,nama,idsatuan,status_code,harga){
    document.getElementById('formBarangTitle').innerText = 'Edit Barang';
    document.getElementById('idBarang').value=id;
    document.getElementById('jenisBarang').value=jenis;
    document.getElementById('namaBarang').value=nama;
    document.getElementById('idsatuanBarang').value=idsatuan;
    document.getElementById('statusBarang').value = status_code; 
    document.getElementById('hargaBarang').value=harga;
    document.getElementById('actionBarang').value='edit';
}
function cancelEditBarang(){
    document.getElementById('formBarangTitle').innerText = 'Tambah Barang';
    document.getElementById('idBarang').value='';
    document.getElementById('jenisBarang').value='B';
    document.getElementById('namaBarang').value='';
    document.getElementById('idsatuanBarang').value='';
    document.getElementById('statusBarang').value='1';
    document.getElementById('hargaBarang').value='';
    document.getElementById('actionBarang').value='add';
}
</script>
<?php endif; ?>


<?php if($activeTab=="margin"): ?>
<h2>Master Margin Penjualan</h2>

<form method="GET" class="filter-form">
    <input type="hidden" name="tab" value="margin">
    <label for="status_filter_margin">Filter Status:</label>
    <select name="status_filter" id="status_filter_margin" onchange="this.form.submit()">
        <option value="1" <?= ($status_filter == '1' ? 'selected' : '') ?>>Aktif</option>
        <option value="all" <?= ($status_filter == 'all' ? 'selected' : '') ?>>Semua Status</option>
    </select>
</form>

<table>
<tr><th>ID</th><th>Presen (%)</th><th>Status</th><th>User</th></tr>
<?php while($m=mysqli_fetch_assoc($margins)): ?>
<tr>
<td><?= $m['idmargin_penjualan'] ?></td>
<td><?= $m['presen'] ?></td>
<td><?= $m['status'] ?></td>
<td><?= $m['username'] ?></td>
</tr>
<?php endwhile; ?>
</table>

<form method="POST" id="formMargin">
<h3 id="formMarginTitle">Tambah Margin Penjualan Baru</h3>
<input type="hidden" name="table" value="margin_penjualan">
<input type="hidden" name="action" value="add">
<input type="hidden" name="current_tab" value="margin"> 
<input type="hidden" name="status_filter_on_submit" value="<?=$status_filter?>">

<label>Persen (%)</label>
<input type="number" name="presen" id="presenMargin" placeholder="Presen (%)" step="0.01" required>


<button class="btn btn-add">Simpan Margin Baru</button>
<button type="button" class="btn" style="background:#aaa;" onclick="cancelEditMargin()">Batal</button>
</form>

<script>
function cancelEditMargin() {
    document.getElementById('presenMargin').value = '';
}
</script>
<?php endif; ?>
</div>
</body>
</html>