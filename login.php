<?php
session_start();
if (isset($_SESSION['username'])) {
    header("location:tampilDataMhs.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Sistem</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f0fdfa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #334155;
        }

        .login-card {
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 380px;
            text-align: center;
        }

        h2 {
            margin: 0 0 10px 0;
            color: #0f766e;
            font-size: 24px;
            font-weight: 800;
        }

        p.subtitle {
            margin: 0 0 30px 0;
            color: #64748b;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
        }

        input {
            width: 100%;
            padding: 14px;
            background-color: #f1f5f9;
            border: 2px solid transparent;
            border-radius: 12px;
            font-family: inherit;
            font-size: 14px;
            box-sizing: border-box;
            transition: all 0.2s;
        }

        input:focus {
            background-color: white;
            border-color: #0d9488;
            outline: none;
            box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.1);
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #0d9488;
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 10px;
        }

        button:hover {
            background-color: #0f766e;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(13, 148, 136, 0.3);
        }
    </style>
</head>
<body>

<div class="login-card">
    <h2>Selamat Datang</h2>
    <p class="subtitle">Silakan login untuk mengakses data mahasiswa.</p>

    <form method="post">
        <div class="form-group">
            <label>NIM</label>
            <input type="text" name="nim" required placeholder="Contoh: A11.2023.12345">
        </div>
        
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="passw" required placeholder="••••••••">
        </div>
        
        <button type="submit" name="login">Masuk Sistem</button>
    </form>
</div>

<?php
if (isset($_POST['login'])) {
    require "koneksi.php";

    $nim_input = mysqli_real_escape_string($conn, $_POST['nim']);
    $pass_input = $_POST['passw'];

    $sql = "SELECT * FROM table_mhs WHERE nim='$nim_input' ORDER BY id DESC LIMIT 1";
    $query = mysqli_query($conn, $sql);

    if (mysqli_num_rows($query) == 1) {
        $data = mysqli_fetch_assoc($query);
        $pass_db = $data['pass'];

        if (password_verify($pass_input, $pass_db) || $pass_input == $pass_db) {
            $_SESSION['username'] = $data['nim'];
            echo "<script>window.location.href='tampilDataMhs.php';</script>";
        } else {
            echo "<script>alert('Password Salah!');</script>";
        }
    } else {
        echo "<script>alert('NIM Tidak Ditemukan!');</script>";
    }
}
?>

</body>
</html>