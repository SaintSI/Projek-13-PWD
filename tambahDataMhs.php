<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Mahasiswa</title>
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
            letter-spacing: -0.5px;
        }

        form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .full-width { grid-column: span 2; }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input, select, textarea {
            width: 100%;
            padding: 14px 16px;
            background-color: #f1f5f9;
            border: 2px solid transparent;
            border-radius: 12px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 500;
            color: #334155;
            box-sizing: border-box;
            transition: all 0.2s;
        }

        input:focus, select:focus, textarea:focus {
            background-color: #ffffff;
            border-color: #0d9488; 
            outline: none;
            box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.1);
        }

        textarea { resize: vertical; min-height: 100px; }

        .option-group {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            padding: 10px 0;
        }

        .option-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            background: #f8fafc;
            padding: 8px 16px;
            border-radius: 50px;
            border: 1px solid #e2e8f0;
            font-size: 13px;
            font-weight: 500;
            transition: 0.2s;
        }

        .option-label:hover { background: #e2e8f0; }

        input[type="radio"], input[type="checkbox"] {
            width: auto;
            accent-color: #0d9488;
        }

        .btn-submit {
            grid-column: span 2;
            background-color: #0d9488;
            color: white;
            border: none;
            padding: 16px;
            font-weight: 700;
            border-radius: 12px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
            transition: 0.2s;
            box-shadow: 0 4px 6px -1px rgba(13, 148, 136, 0.3);
        }

        .btn-submit:hover {
            background-color: #0f766e;
            transform: translateY(-2px);
        }

        .btn-back {
            grid-column: span 2;
            text-align: center;
            text-decoration: none;
            color: #64748b;
            font-size: 14px;
            font-weight: 500;
            padding: 10px;
        }
        .btn-back:hover { color: #0d9488; }

        @media (max-width: 640px) {
            form { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
            .form-container { padding: 30px 20px; }
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Input Data Mahasiswa</h2>
    
    <form action="simpanDataMhs.php" method="POST">
        
        <div>
            <label>NIM</label>
            <input type="text" name="nim" placeholder="A11.xxxx" required>
        </div>
        <div>
            <label>Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Nama Mahasiswa" required>
        </div>

        <div>
            <label>Tempat Lahir</label>
            <input type="text" name="tempat_lahir" required>
        </div>
        <div>
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" required>
        </div>

        <div>
            <label>Umur</label>
            <input type="number" name="umur" required>
        </div>
        <div>
            <label>Jumlah Saudara</label>
            <input type="number" name="jmlSaudara" required>
        </div>

        <div class="full-width">
            <label>Alamat Lengkap</label>
            <textarea name="alamat" placeholder="Nama Jalan, RT/RW, Kelurahan..." required></textarea>
        </div>

        <div>
            <label>Kota</label>
            <select name="kota" required>
                <option value="">-- Pilih Kota --</option>
                <option value="Semarang">Semarang</option>
                <option value="Jakarta">Jakarta</option>
                <option value="Bandung">Bandung</option>
                <option value="Surabaya">Surabaya</option>
            </select>
        </div>
        <div>
            <label>No HP</label>
            <input type="text" name="no_hp" placeholder="08xxxxx" required>
        </div>

        <div class="full-width">
            <label>Jenis Kelamin</label>
            <div class="option-group">
                <label class="option-label"><input type="radio" name="jk" value="Laki - Laki" required> Laki-laki</label>
                <label class="option-label"><input type="radio" name="jk" value="Perempuan"> Perempuan</label>
            </div>
        </div>

        <div class="full-width">
            <label>Status</label>
            <div class="option-group">
                <label class="option-label"><input type="radio" name="status" value="Kawin" required> Kawin</label>
                <label class="option-label"><input type="radio" name="status" value="Belum Kawin"> Belum Kawin</label>
            </div>
        </div>

        <div class="full-width">
            <label>Hobi</label>
            <div class="option-group">
                <label class="option-label"><input type="checkbox" name="hobi[]" value="Membaca"> Membaca</label>
                <label class="option-label"><input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga</label>
                <label class="option-label"><input type="checkbox" name="hobi[]" value="Musik"> Musik</label>
                <label class="option-label"><input type="checkbox" name="hobi[]" value="Coding"> Coding</label>
                <label class="option-label"><input type="checkbox" name="hobi[]" value="Traveling"> Traveling</label>
            </div>
        </div>

        <div class="full-width">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        
        <div class="full-width">
            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn-submit">Simpan Data</button>
        <a href="tampilDataMhs.php" class="btn-back">Kembali ke Dashboard</a>
    </form>
</div>

</body>
</html>