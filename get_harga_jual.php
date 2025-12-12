<?php
include "koneksi.php";

$idbarang = $_GET['idbarang'] ?? 0;

if ($idbarang == 0) {
    echo json_encode(['harga_jual' => 0, 'stok' => 0]);
    exit;
}

$sql = "SELECT 
            b.harga AS harga_dasar, 
            hitung_margin_aktif() AS margin_persen,
            COALESCE(vs.stok_akhir, 0) AS stok_saat_ini
        FROM barang b
        LEFT JOIN view_stok_barang vs ON b.idbarang = vs.idbarang
        WHERE b.idbarang = $idbarang";

$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

$harga_dasar = $data['harga_dasar'] ?? 0;
$margin_persen = ($data['margin_persen'] ?? 0) / 100; 
$stok_saat_ini = $data['stok_saat_ini'] ?? 0;

$harga_kotor = $harga_dasar * (1 + $margin_persen);

$harga_jual_final = ceil( $harga_kotor / 100 ) * 100;
header('Content-Type: application/json');
echo json_encode(['harga_jual' => $harga_jual_final, 'stok' => $stok_saat_ini]);
exit;
?>