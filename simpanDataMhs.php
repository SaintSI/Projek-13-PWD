<?php
function bersihkan($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

function validasiNama($nama) {
    if (empty($nama)) return "Nama tidak boleh kosong.";
    if (!preg_match("/^[a-zA-Z\s]+$/", $nama)) return "Nama hanya boleh mengandung huruf dan spasi.";
    return true;
}

function validasiUmur($umur) {
    if (empty($umur)) return "Umur tidak boleh kosong.";
    if (!is_numeric($umur)) return "Umur harus berupa angka.";
    return true;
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

$pass_raw = $_POST['password'] ?? ''; 

if(empty($pass_raw)) {
    die("Password wajib diisi!");
}

$pass_hash = password_hash($pass_raw, PASSWORD_DEFAULT); 

$hobi_list = [];
if (!empty($_POST['hobi'])) {
    foreach ($_POST['hobi'] as $h) {
        $hobi_list[] = bersihkan($h);
    }
    $hobi_output = implode(", ", $hobi_list);
} else {
    $hobi_output = "Tidak ada hobi";
}

$cek_nama = validasiNama($nama);
$cek_umur = validasiUmur($umur);

if ($cek_nama !== true) die("<h3>Gagal: $cek_nama</h3>");
if ($cek_umur !== true) die("<h3>Gagal: $cek_umur</h3>");

include 'koneksi.php';

$sql = "INSERT INTO table_mhs (nim, nama, umur, tempatLahir, tanggaLahir, jmlSaudara, alamat, kota, noHP, jenisKelamin, status, hobi, email, pass) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param("ssiissssssssss", $nim, $nama, $umur, $tempat_lahir, $tanggal_lahir, $jml_saudara, $alamat, $kota, $no_hp, $jk, $status, $hobi_output, $email, $pass_hash);

if ($stmt->execute()) {

} else {
    die("<h3>Gagal menyimpan data: " . $stmt->error . "</h3>");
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
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #f0fdfa; 
            display: flex; justify-content: center; align-items: center; 
            min-height: 100vh; margin: 0; 
        }

        .success-card { 
            background: white; 
            padding: 50px; 
            border-radius: 24px; 
            text-align: center; 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.05); 
            max-width: 400px; width: 100%; 
        }

        .icon-circle {
            width: 80px; height: 80px;
            background: #dcfce7; 
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px auto;
        }

        .icon { font-size: 40px; color: #166534; } 

        h2 { margin: 0 0 10px 0; color: #115e59; font-size: 24px; }
        p { color: #64748b; margin-bottom: 30px; line-height: 1.5; }

        .btn {
            display: block; width: 100%; padding: 14px;
            border-radius: 12px; text-decoration: none; font-weight: 600;
            margin-bottom: 12px; transition: 0.2s;
        }

        .btn-primary { background: #0d9488; color: white; box-shadow: 0 4px 6px -1px rgba(13, 148, 136, 0.3); }
        .btn-primary:hover { background: #0f766e; transform: translateY(-2px); }
        
        .btn-secondary { background: white; color: #0f766e; border: 1px solid #ccfbf1; }
        .btn-secondary:hover { border-color: #0d9488; }
    </style>
</head>
<body>
    <div class="success-card">
        <div class="icon-circle">
            <span class="icon">✓</span>
        </div>
        <h2>Berhasil Disimpan!</h2>
        <p>Data mahasiswa <b><?= $nama ?></b> telah berhasil masuk ke database.</p>
        
        <a href="tampilDataMhs.php" class="btn btn-primary">Lihat Dashboard</a>
        <a href="tambahDataMhs.php" class="btn btn-secondary">Tambah Data Lagi</a>
    </div>
</body>
</html>