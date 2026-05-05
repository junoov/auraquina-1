<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Metode Checkout | Auraquina</title>
    <style>
        /* --- RESET & BODY LAYOUT --- */
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #fdfbfb;
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* Memaksa tinggi body minimal selayar penuh */
        }

        /* --- WRAPPER KONTEN UTAMA --- */
        .main-content {
            flex: 1; /* Ini yang membuat konten mendorong footer ke paling bawah */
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

        .cards-wrapper {
            display: flex;
            gap: 40px;
            max-width: 900px;
            width: 100%;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        /* --- DESAIN KARTU --- */
        .card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            width: 320px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card h2 { font-family: 'Georgia', serif; color: #d4a373; margin-top: 0; }
        .card p { color: #666; line-height: 1.5; margin-bottom: 20px; }

        .feature-list { text-align: left; margin-bottom: 30px; color: #555; font-size: 0.95em; }
        .feature-list div { margin-bottom: 12px; }

        /* --- TOMBOL --- */
        .btn {
            padding: 15px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
            display: block;
        }
        .btn-primary { background: #d4a373; color: white; border: none; }
        .btn-primary:hover { background: #c39262; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(212, 163, 115, 0.3); }
        
        .btn-outline { background: transparent; color: #d4a373; border: 2px solid #d4a373; }
        .btn-outline:hover { background: #faedef; transform: translateY(-2px); }

        @media (max-width: 768px) {
            .back-link { position: static; align-self: flex-start; margin-bottom: 20px; left: 0; }
        }
    </style>
</head>
<body>

    <div class="main-content">
        
        <a href="javascript:history.back()" class="back-link">&larr; Kembali</a>
        
        <div class="cards-wrapper">
            <div class="card">
                <div>
                    <h2>Buat Akun Baru</h2>
                    <p>Dapatkan pengalaman belanja yang lebih eksklusif bersama Auraquina.</p>
                    <div class="feature-list">
                        <div>✨ Menyimpan alamat pengiriman</div>
                        <div>✨ Melihat riwayat pesanan</div>
                        <div>✨ Tracking status order</div>
                        <div>✨ Checkout jadi lebih cepat</div>
                        <div>✨ Mendapatkan promo & diskon spesial</div>
                    </div>
                </div>
                <a href="register.php" class="btn btn-primary">Buat Akun Sekarang</a>
            </div>

            <div class="card">
                <div>
                    <h2>Checkout Sebagai Tamu</h2>
                    <p>Lanjutkan pembelian tanpa membuat akun.</p>
                    <br><br>
                    <p style="color: #999; font-style: italic; font-size: 0.9em;">✨ (Hanya mengisi data pengiriman dasar)</p>
                </div>
                <a href="checkout_form.php" class="btn btn-outline">Lanjutkan Tanpa Akun</a>
            </div>
        </div>

    </div>

    <?php include 'footer.php'; ?>

</body>
</html>