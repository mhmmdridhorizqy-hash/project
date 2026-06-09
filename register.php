<?php

include 'database.php';
$error = '';

//proses register

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $pass = trim($_POST['password'] ?? '');

    if ($nama === '' || $username === '' || $pass === '') {
        $error = 'Semua field harus diisi.';
    } else {
        $nama = mysqli_real_escape_string($koneksi, $nama);
        $username = mysqli_real_escape_string($koneksi, $username);
        $pass = md5($pass);
        $cekusername = mysqli_query($koneksi, "SELECT * FROM users WHERE username ='$username'");
        if ($cekusername === false) {
          $error = 'Kesalahan database: ' . mysqli_error($koneksi);
        } elseif (mysqli_num_rows($cekusername) > 0) {
            $error = 'Username Anda sudah terdaftar.';
        } else {
            $result = mysqli_query(
            $koneksi,
                "INSERT INTO users (nama, username, password) VALUES ('$nama', '$username', '$pass')"
            );
            if ($result === false) {
            $error = 'Gagal menyimpan data: ' . mysqli_error($koneksi);
            } else {
                echo "<script> alert('Register Berhasil'); window.location='login.php'</script>";
                exit;
            }
        }
    }
}
?>



<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --page-bg: #070814;
            --panel-bg: rgba(11, 16, 40, 0.88);
            --panel-border: rgba(255, 255, 255, 0.05);
            --text-primary: #f3f4f6;
            --text-secondary: rgba(255, 255, 255, 0.72);
            --accent-primary: #6d5dfc;
            --accent-success: #22c55e;
            --accent-warning: #f59e0b;
            --accent-danger: #ec4899;
            --accent-info: #38bdf8;
        }
        body {
            background: radial-gradient(circle at top left, rgba(109, 93, 252, 0.18), transparent 20%),
                        radial-gradient(circle at bottom right, rgba(56, 189, 248, 0.14), transparent 20%),
                        linear-gradient(180deg, #050511 0%, #090b1f 100%);
            color: var(--text-primary);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }
        .register-card {
            background: var(--panel-bg);
            backdrop-filter: blur(16px);
            border: 1px solid var(--panel-border);
            border-radius: 22px;
            box-shadow: 0 25px 55px rgba(0, 0, 0, 0.4);
            padding: 30px;
            width: 100%;
            max-width: 420px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .register-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 35px 70px rgba(0, 0, 0, 0.45);
        }
        .form-head h1 {
            text-align: center;
            margin-bottom: 20px;
            color: var(--text-primary);
        }
        .register-form {
            display: flex;
            flex-direction: column;
        }
        .field-group {
            margin-bottom: 18px;
        }
        .field-group label {
            display: block;
            margin-bottom: 6px;
            color: var(--text-secondary);
        }
        .field-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.06);
            color: var(--text-primary);
        }
        .field-group input:focus {
            border-color: rgba(109, 93, 252, 0.45);
            box-shadow: 0 0 0 0.2rem rgba(109, 93, 252, 0.18);
            outline: none;
            color: var(--text-primary);
        }
        .register-btn {
            padding: 12px 16px;
            border-radius: 999px;
            background: linear-gradient(135deg, #6d5dfc 0%, #3b82f6 100%);
            border: none;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .register-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 16px 30px rgba(0, 0, 0, 0.25);
        }
        .form-footer {
            text-align: center;
            margin-top: 18px;
        }
        .form-footer a {
            color: var(--accent-info);
            text-decoration: none;
        }
        .form-footer a:hover {
            text-decoration: underline;
        }
        .alert {
            background: rgba(220, 38, 38, 0.12);
            border-color: rgba(248, 113, 113, 0.3);
            color: #fee2e2;
        }
    </style>
  </head>
  <body>
    <div class="register-card">
      <div class="form-head">
        <h1>Buat Akun</h1>
      </div>
      <form action="" method="post" class="register-form">
        <div class="field-group">
          <label for="nama">Nama</label>
          <input type="text" id="nama" name="nama" placeholder="Masukkan nama Anda" required>
        </div>
        <div class="field-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" placeholder="Masukkan username" required>
        </div>
        <div class="field-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="••••••••" required>
        </div>
        <button type="submit" class="register-btn" name="login">Register</button>
        <?php if (!empty($error)) : ?>
            <div class="alert alert-danger mt-3" role="alert"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
      </form>
      <div class="form-footer">
        <a href="login.php">Sudah punya akun? Login</a>
      </div>
    </div>
  </body>
</html>