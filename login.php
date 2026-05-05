<?php
session_start();
// Jika sudah login, lempar ke index
if (isset($_SESSION['pelanggan_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Auraquina</title>
    <style>
        /* --- RESET & BODY LAYOUT --- */
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #fdfbfb;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* --- WRAPPER KONTEN UTAMA --- */
        .main-content {
            flex: 1; 
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            position: relative;
        }

        .back-link {
            position: absolute;
            top: 40px;
            left: 50px;
            text-decoration: none;
            color: #777;
            font-weight: bold;
            font-size: 1.1em;
            transition: 0.3s;
        }
        .back-link:hover { color: #d4a373; }

        /* --- DESAIN FORM KARTU --- */
        .auth-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            text-align: center;
        }

        .auth-card h2 { font-family: 'Georgia', serif; color: #d4a373; margin-top: 0; font-size: 2em; letter-spacing: 2px;}
        .auth-card p { color: #666; margin-bottom: 30px; font-size: 0.9em; }

        .input-group { text-align: left; margin-bottom: 20px; }
        .input-group label { display: block; font-weight: bold; color: #555; margin-bottom: 8px; font-size: 0.9em; }
        .input-group input { 
            width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; 
            box-sizing: border-box; font-size: 1em; transition: 0.3s; outline: none;
        }
        .input-group input:focus { border-color: #d4a373; box-shadow: 0 0 8px rgba(212, 163, 115, 0.2); }

        .btn-primary { 
            background: #d4a373; color: white; border: none; padding: 15px; 
            width: 100%; border-radius: 8px; font-weight: bold; font-size: 1.1em;
            cursor: pointer; transition: 0.3s; margin-top: 10px;
        }
        .btn-primary:hover { background: #c39262; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(212, 163, 115, 0.3); }

        .auth-links { margin-top: 25px; font-size: 0.9em; color: #666; }
        .auth-links a { color: #d4a373; text-decoration: none; font-weight: bold; transition: 0.3s; }
        .auth-links a:hover { text-decoration: underline; }

        @media (max-width: 768px) {
            .back-link { position: static; align-self: flex-start; margin-bottom: 20px; left: 0; }
        }
    </style>
</head>
<body>

    <div class="main-content">
        <a href="index.php" class="back-link">&larr; Beranda</a>
        
        <div class="auth-card">
            <h2>AURAQUINA</h2>
            <p>Silakan masuk ke akun Anda</p>
            
            <form action="proses_login.php" method="POST">
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Masukkan email Anda" required>
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password Anda" required>
                </div>
                <button type="submit" class="btn-primary" name="login">Masuk</button>
            </form>

            <div class="auth-links">
                Belum punya akun? <a href="register.php">Daftar Sekarang</a>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

</body>
</html>