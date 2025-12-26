<?php
require "koneksi.php";
$id = $_GET['kode']; 
$sql = "SELECT * FROM table_mhs WHERE id = '$id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $hobi_array = explode(", ", $row['hobi']);
} else {
    echo "Data tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Mahasiswa</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f0fdfa;
            color: #334155;
            display: flex;
            justify-content: center;
            padding: 40px 20px;
            min-height: 100vh;
        }

        .form-container {
            background: white;
            width: 100%;
            max-width: 750px;
            padding: 50px;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.05);
        }

        h2 {
            margin: 0 0 30px 0;
            color: #0f766e;
            font-size: 24px;
            font-weight: 800;
            text-align: center;
        }

        form { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .full-width { grid-column: span 2; }

        label {
            display: block; margin-bottom: 8px; font-size: 13px;
            font-weight: 600; color: #64748b; text-transform: uppercase;
        }

        input, select, textarea {
            width: 100%; padding: 14px 16px; background-color: #f1f5f9;
            border: 2px solid transparent; border-radius: 12px;
            font-family: inherit; font-size: 14px; color: #334155; box-sizing: border-box;
        }

        input:focus, select:focus, textarea:focus {
            background-color: white; border-color: #0d9488; outline: none;
        }

        .option-group { display: flex; gap: 15px; flex-wrap: wrap; padding: 5px 0; }
        
        .option-label {
            display: flex; align-items: center; gap: 8px; cursor: pointer;
            background: #f8fafc; padding: 8px 16px; border-radius: 50px;
            border: 1px solid #e2e8f0; font-size: 13px; font-weight: 500;
        }
        .option-label:hover { background: #e2e8f0; }
        
        input[type="radio"], input[type="checkbox"] { width: auto; accent-color: #0d9488; }

        .btn-submit {
            grid-column: span 2; background-color: #0d9488; color: white;
            border: none; padding: 16px; font-weight: 700; border-radius: 12px;
            cursor: pointer; font-size: 16px; margin-top: 10px;
        }
        .btn-submit:hover { background-color: #0f766e; transform: translateY(-2px); }

        .btn-back {
            grid-column: span 2; text-align: center; text-decoration: none;
            color: #64748b; font-size: 14px; font-weight: 500; padding: 10px;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Edit Data Mahasiswa</h2>
    
    <form action="simpanKoreksiDataMhs.php" method="POST">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <div>
            <label>NIM</label>
            <input type="text" name="nim" value="<?= $row['nim'] ?>" required>
        </div>
        <div>
            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="<?= $row['nama'] ?>" required>
        </div>
        <div>
            <label>Tempat Lahir</label>
            <input type="text" name="tempatLahir" value="<?= $row['tempatLahir'] ?>">
        </div>
        <div>
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggaLahir" value="<?= $row['tanggaLahir'] ?>">
        </div>
        <div>
            <label>Umur</label>
            <input type="number" name="umur" value="<?= $row['umur'] ?>">
        </div>
        <div>
            <label>Jumlah Saudara</label>
            <input type="number" name="jmlSaudara" value="<?= $row['jmlSaudara'] ?>">
        </div>

        <div class="full-width">
            <label>Alamat</label>
            <textarea name="alamat" rows="3"><?= $row['alamat'] ?></textarea>
        </div>

        <div>
            <label>Kota</label>
            <input type="text" name="kota" value="<?= $row['kota'] ?>">
        </div>
        <div>
            <label>No HP</label>
            <input type="text" name="noHP" value="<?= $row['noHP'] ?>">
        </div>

        <div class="full-width">
            <label>Jenis Kelamin</label>
            <div class="option-group">
                <label class="option-label"><input type="radio" name="jenisKelamin" value="Laki - Laki" <?= ($row['jenisKelamin'] == 'Laki - Laki') ? 'checked' : '' ?>> Laki-laki</label>
                <label class="option-label"><input type="radio" name="jenisKelamin" value="Perempuan" <?= ($row['jenisKelamin'] == 'Perempuan') ? 'checked' : '' ?>> Perempuan</label>
            </div>
        </div>

        <div class="full-width">
            <label>Status</label>
            <div class="option-group">
                <label class="option-label"><input type="radio" name="status" value="Kawin" <?= ($row['status'] == 'Kawin') ? 'checked' : '' ?>> Kawin</label>
                <label class="option-label"><input type="radio" name="status" value="Belum Kawin" <?= ($row['status'] == 'Belum Kawin') ? 'checked' : '' ?>> Belum Kawin</label>
            </div>
        </div>

        <div class="full-width">
            <label>Hobi</label>
            <div class="option-group">
                <?php 
                $list_hobi = ["Membaca", "Olahraga", "Musik", "Coding", "Traveling"];
                foreach($list_hobi as $h) {
                    $checked = in_array($h, $hobi_array) ? "checked" : "";
                    echo "<label class='option-label'><input type='checkbox' name='hobi[]' value='$h' $checked> $h</label>";
                }
                ?>
            </div>
        </div>

        <div class="full-width">
            <label>Email</label>
            <input type="email" name="email" value="<?= $row['email'] ?>">
        </div>

        <div class="full-width">
            <label>Password (Isi hanya jika ingin mengubah)</label>
            <input type="password" name="pass" placeholder="Password baru...">
        </div>

        <button type="submit" class="btn-submit">Simpan Perubahan</button>
        <a href="tampilDataMhs.php" class="btn-back">Batal & Kembali</a>
    </form>
</div>
</body>
</html>