<?php
include 'koneksi.php';

$nim = '12345678';
$nama = 'Test User';
$umur = 20;
$tempatLahir = 'Semarang';
$tanggalLahir = '2003-01-01';
$jmlSaudara = 1;
$alamat = 'Jl. Test No. 1';
$kota = 'Semarang';
$noHP = '081234567890';
$jenisKelamin = 'Laki - Laki';
$status = 'Belum Kawin';
$hobi = 'Coding';
$email = 'test@example.com';
$pass_raw = 'password123';
$pass_hash = password_hash($pass_raw, PASSWORD_DEFAULT);

$sql = "INSERT INTO table_mhs (nim, nama, umur, tempatLahir, tanggaLahir, jmlSaudara, alamat, kota, noHP, jenisKelamin, status, hobi, email, pass) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssiissssssssss", $nim, $nama, $umur, $tempatLahir, $tanggalLahir, $jmlSaudara, $alamat, $kota, $noHP, $jenisKelamin, $status, $hobi, $email, $pass_hash);

if ($stmt->execute()) {
    echo "Test user inserted successfully. NIM: 12345678, Password: password123";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
