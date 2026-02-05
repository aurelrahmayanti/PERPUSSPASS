<?php 
    $ps = "";
    if (isset($_POST['login'])) {
        $us = $_POST['username'];
        $pw = $_POST['password'];

        // Logika pengecekan login
        if ($us == "aurel" && $pw == "0828") {
            setcookie('login', "login berhasil", time() + 3600, "/");
            header("Location: ./index.php"); // Pastikan path tujuan benar
            exit();
        } else {
            $ps = "Username atau password salah!";
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login E-Library - Soft Pink Edition</title>
    <style>
        /* Dasar Halaman */
        body {
            margin: 0; padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fce4ec;
            display: flex; justify-content: center; align-items: center;
            height: 100vh;
        }

        /* Container Utama */
        .login-container {
            display: flex;
            width: 800px;
            max-width: 95%;
            background-color: #fff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        /* Bagian Kiri (Branding) */
        .left-panel {
            background-color: #f06292;
            color: white;
            padding: 40px;
            width: 40%;
            display: flex; flex-direction: column;
            justify-content: center; align-items: center;
            text-align: center;
        }

        .left-panel h1 { margin: 10px 0; font-size: 24px; }
        .left-panel p { font-size: 14px; opacity: 0.9; line-height: 1.6; }

        /* Bagian Kanan (Formulir) */
        .right-panel {
            padding: 50px;
            width: 60%;
            background-color: #fffafb;
        }

        .right-panel h2 { color: #880e4f; margin-bottom: 5px; }
        .subtitle { color: #ad1457; font-size: 13px; margin-bottom: 30px; }

        /* Input Styling */
        .input-group { margin-bottom: 20px; }
        .input-group label {
            display: block; margin-bottom: 8px;
            font-weight: 600; color: #444; font-size: 14px;
        }

        .input-group input {
            width: 100%; padding: 12px;
            border: 2px solid #f8bbd0;
            border-radius: 8px; box-sizing: border-box;
            outline: none; transition: 0.3s;
        }

        .input-group input:focus { border-color: #f06292; }

        /* Alert Box */
        .alert {
            background-color: #ffcdd2;
            color: #b71c1c;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            border: 1px solid #ef9a9a;
        }

        .options {
            display: flex; justify-content: space-between;
            align-items: center; font-size: 13px; margin-bottom: 30px;
        }
        .options a { color: #d81b60; text-decoration: none; font-weight: bold; }

        .login-btn {
            width: 100%; padding: 14px;
            background-color: #f06292; color: white;
            border: none; border-radius: 8px;
            font-size: 16px; font-weight: bold;
            cursor: pointer; transition: 0.3s;
        }

        .login-btn:hover { background-color: #ec407a; }

        .footer-text {
            text-align: center; margin-top: 30px;
            font-size: 11px; color: #f06292;
        }

        @media (max-width: 600px) {
            .login-container { flex-direction: column; }
            .left-panel, .right-panel { width: 100%; padding: 30px; box-sizing: border-box; }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="left-panel">
            <div style="font-size: 50px; margin-bottom: 10px;">📚</div>
            <h1>E-Library</h1>
            <p>Sistem Informasi Perpustakaan Digital<br>SMK Pasundan Subang</p>
        </div>

        <div class="right-panel">
            <h2>Selamat Datang</h2>
            <p class="subtitle">Masukkan kredensial akun Anda untuk melanjutkan.</p>
            
            <?php if ($ps != ""): ?>
                <div class="alert">
                    <?= $ps ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="input-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" placeholder="Masukkan username" required>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="********" required>
                </div>

                <div class="options">
                    <label>
                        <input type="checkbox" name="remember"> Ingat saya
                    </label>
                    <a href="#">Lupa Password?</a>
                </div>

                <button type="submit" class="login-btn" name="login">Masuk Sekarang</button>
            </form>

            <div class="footer-text">
                &copy; 2026 SMK Pasundan Subang
            </div>
        </div>
    </div>

</body>
</html>