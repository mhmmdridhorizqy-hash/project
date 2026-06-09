<?php

session_start();
include 'database.php';
$error = '';
if(isset($_SESSION['login'])){
    header("Location: dashboard.php");
    exit;
}

if(isset($_POST['btnlogin'])){
    $username = trim($_POST['username'] ?? '');
    $pass = trim($_POST['pass'] ?? '');

    if ($username === '' || $pass === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $username = mysqli_real_escape_string($koneksi, $username);
        $pass = md5($pass);

        $result = mysqli_query(
            $koneksi,
            "SELECT * FROM users WHERE username='$username' AND password='$pass'"
        );

        if ($result === false) {
            $error = 'Terjadi kesalahan database: ' . mysqli_error($koneksi);
        } else {
            $row = mysqli_num_rows($result);
            if ($row > 0) {
                $_SESSION['login'] = $username;
                header("Location: dashboard.php");
                exit;
            } else {
                $error = 'Username atau password salah.';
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
    <title>Login - Kasir</title>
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
        }
        .login-card {
            background: var(--panel-bg);
            backdrop-filter: blur(16px);
            border: 1px solid var(--panel-border);
            border-radius: 22px;
            box-shadow: 0 25px 55px rgba(0, 0, 0, 0.4);
            padding: 30px;
            width: 100%;
            max-width: 420px;
        }
        .login-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 35px 70px rgba(0, 0, 0, 0.45);
        }
        .form-head h1 {
            text-align: center;
            margin-bottom: 20px;
            color: var(--text-primary);
        }
        .login-form {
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
        .login-btn {
            padding: 12px 16px;
            border-radius: 999px;
            background: linear-gradient(135deg, #6d5dfc 0%, #3b82f6 100%);
            border: none;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .login-btn:hover {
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
    <div class="login-card">
      <div class="form-head">
        <h1>Masukkan Akun</h1>
      </div>
      <form action="" method="post" class="login-form">
        <div class="field-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" placeholder="Masukkan username" required>
        </div>
        <div class="field-group">
          <label for="pass">Password</label>
          <input type="password" id="pass" name="pass" placeholder="••••••••" required>
        </div>
        <button type="submit" class="login-btn" name="btnlogin">Masuk Sekarang</button>
        <?php if (!empty($error)) : ?>
            <div class="alert alert-danger mt-3" role="alert"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
      </form>
      <div class="form-footer">
        <a href="register.php">Belum punya akun? Daftar</a>
      </div>
    </div>
  </body>
</html>
