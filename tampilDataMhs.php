<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');

        :root {
            --primary: #0d9488;       
            --primary-hover: #0f766e; 
            --bg-body: #f0fdfa;       
            --bg-card: #ffffff;
            --text-main: #134e4a;     
            --text-muted: #64748b;
            --input-bg: #f1f5f9;
            --radius: 12px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .header-title h1 {
            font-size: 28px;
            font-weight: 800;
            margin: 0;
            color: #115e59;
            letter-spacing: -0.5px;
        }

        .header-title p {
            margin: 5px 0 0 0;
            color: var(--text-muted);
            font-size: 14px;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 50px; 
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 6px -1px rgba(13, 148, 136, 0.2);
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(13, 148, 136, 0.3);
        }

        .btn-danger {
            background-color: #ffe4e6;
            color: #e11d48;
            box-shadow: none;
        }
        
        .btn-danger:hover { background-color: #fecdd3; }

        .btn-print {
            background-color: white;
            color: var(--text-main);
            border: 1px solid #ccfbf1;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }
        .btn-print:hover { border-color: var(--primary); color: var(--primary); }

        .card {
            background: var(--bg-card);
            border-radius: 20px; 
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.01);
            border: none;
            overflow: hidden;
            padding: 5px;
        }

        .table-wrapper {
            overflow-x: auto;
            border-radius: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            white-space: nowrap;
        }

        thead {
            background-color: #ccfbf1; 
        }

        th {
            padding: 18px 24px;
            text-align: left;
            font-weight: 700;
            color: #115e59;
            font-size: 13px;
            text-transform: uppercase;
        }

        td {
            padding: 20px 24px;
            border-bottom: 1px solid #f0fdfa;
            color: #334155;
            vertical-align: middle;
        }

        tr:last-child td { border-bottom: none; }
        
        tr:hover td { background-color: #f0fdfa; }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            background: #f1f5f9;
            color: #475569;
        }

        .badge-active { background: #dcfce7; color: #166534; }
        
        .action-group { display: flex; gap: 10px; justify-content: flex-end; }
        
        .btn-sm {
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
        }
        
        .btn-edit { background: #e0f2fe; color: #0284c7; }
        .btn-edit:hover { background: #bae6fd; }
        
        .btn-del { background: #fee2e2; color: #dc2626; }
        .btn-del:hover { background: #fecaca; }

        .empty-state { padding: 80px; text-align: center; color: #94a3b8; }
    </style>
</head>
<body>

    <div class="container">
        <div class="header-section">
            <div class="header-title">
                <h1>Mahasiswa.</h1>
                <p>Sistem Manajemen Data Terpadu</p>
            </div>
            <div style="display: flex; gap: 12px;">
                <a href="cetakDataMhsPdf.php" target="_blank" class="btn btn-print">🖨️ Cetak PDF</a>
                <a href="tambahDataMhs.php" class="btn btn-primary">＋ Input Data</a>
                <a href="logout.php" class="btn btn-danger">Keluar</a>
            </div>
        </div>

        <div class="card">
            <div class="table-wrapper">
                <?php
                include 'koneksi.php';
                $sql = "SELECT * FROM table_mhs ORDER BY id DESC"; 
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    echo "<table>";
                    echo "<thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Detail Pribadi</th>
                                <th>Kontak</th>
                                <th>Alamat</th>
                                <th>Status</th>
                                <th style='text-align:right'>Opsi</th>
                            </tr>
                          </thead>
                          <tbody>";

                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>
                                <div style='font-weight:700; font-size:15px; color:#115e59'>{$row['nama']}</div>
                                <div style='font-size:12px; color:#64748b; margin-top:4px'>{$row['nim']}</div>
                              </td>";
                        
                        echo "<td>
                                <div style='font-weight:500'>{$row['umur']} Tahun</div>
                                <div style='font-size:12px; color:#64748b'>{$row['tempatLahir']}, {$row['tanggaLahir']}</div>
                              </td>";

                        echo "<td>
                                <div style='font-weight:500'>{$row['noHP']}</div>
                                <div style='font-size:12px; color:#0d9488'>{$row['email']}</div>
                              </td>";

                        echo "<td style='max-width: 200px; overflow: hidden; text-overflow: ellipsis; color:#64748b'>
                                {$row['kota']}
                              </td>";

                        echo "<td><span class='badge badge-active'>{$row['status']}</span></td>";

                        echo "<td>
                                <div class='action-group'>
                                    <a href='koreksiDataMhs.php?kode={$row['id']}' class='btn-sm btn-edit'>Edit</a>
                                    <a href='hapusDataMhs.php?kode={$row['id']}' class='btn-sm btn-del' onclick=\"return confirm('Hapus data {$row['nama']}?')\">Hapus</a>
                                </div>
                              </td>";
                        echo "</tr>";
                    }
                    echo "</tbody></table>";
                } else {
                    echo "<div class='empty-state'>Belum ada data tersedia.</div>";
                }
                $conn->close();
                ?>
            </div>
        </div>
    </div>
</body>
</html>