<?php

function bersihkan($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

$nim            = bersihkan($_POST['nim'] ?? '-');
$nama           = bersihkan($_POST['nama'] ?? '-');
$umur           = bersihkan($_POST['umur'] ?? '-');
$tempat_lahir   = bersihkan($_POST['tempat_lahir'] ?? '-');
$tanggal_lahir  = bersihkan($_POST['tanggal_lahir'] ?? '-');
$jml_saudara    = bersihkan($_POST['jmlSaudara'] ?? '0'); 
$alamat         = bersihkan($_POST['alamat'] ?? '-');
$kota           = bersihkan($_POST['kota'] ?? '-');
$no_hp          = bersihkan($_POST['no_hp'] ?? '-');
$jk             = isset($_POST['jk']) ? bersihkan($_POST['jk']) : "-";
$status         = isset($_POST['status']) ? bersihkan($_POST['status']) : "-";
$email          = bersihkan($_POST['email'] ?? '-');

$raw_pass       = $_POST['password'] ?? ''; 
if(empty($raw_pass)) {
    die("Password tidak boleh kosong!");
}
$pass_hash      = password_hash($raw_pass, PASSWORD_DEFAULT); 

$hobi_list = [];
if (!empty($_POST['hobi'])) {
    foreach ($_POST['hobi'] as $h) {
        $hobi_list[] = bersihkan($h);
    }
    $hobi_output = implode(", ", $hobi_list);
} else {
    $hobi_output = "Tidak ada hobi";
}

include 'koneksi.php';

$sql = "INSERT INTO table_mhs (nim, nama, umur, tempatLahir, tanggaLahir, jmlSaudara, alamat, kota, noHP, jenisKelamin, status, hobi, email, pass) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param("ssiissssssssss", $nim, $nama, $umur, $tempat_lahir, $tanggal_lahir, $jml_saudara, $alamat, $kota, $no_hp, $jk, $status, $hobi_output, $email, $pass_hash);

if ($stmt->execute()) {

} else {
    die("Gagal menyimpan: " . $stmt->error);
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Tersimpan</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .success-card { background: white; padding: 40px; border-radius: 16px; text-align: center; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); width: 100%; max-width: 400px;}
        .icon { font-size: 50px; color: #10b981; display: block; margin-bottom: 20px;}
        h2 { margin: 0 0 10px 0; color: #0f172a; }
        .btn { display: block; width: 100%; padding: 12px; border-radius: 8px; text-decoration: none; font-weight: 600; margin-top: 10px; text-align: center; box-sizing: border-box;}
        .btn-primary { background: #4f46e5; color: white; }
        .btn-secondary { background: white; color: #4f46e5; border: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <div class="success-card">
        <span class="icon">✅</span>
        <h2>Berhasil Disimpan!</h2>
        <p>Data mahasiswa <b><?= $nama ?></b> berhasil disimpan dengan password terenkripsi.</p>
        <a href="tampilDataMhs.php" class="btn btn-primary">Lihat Dashboard</a>
        <a href="tambahDataMhs.php" class="btn btn-secondary">Tambah Data Lagi</a>
    </div>
</body>
</html>