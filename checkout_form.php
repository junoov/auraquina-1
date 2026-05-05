<?php 
session_start(); 

// Mengecek apakah ada data pelanggan di memori (sudah login atau belum)
$nama_default = isset($_SESSION['pelanggan_nama']) ? $_SESSION['pelanggan_nama'] : "";
$nohp_default = isset($_SESSION['pelanggan_nohp']) ? $_SESSION['pelanggan_nohp'] : "";
$email_default = isset($_SESSION['pelanggan_email']) ? $_SESSION['pelanggan_email'] : "";
$alamat_default = isset($_SESSION['pelanggan_alamat']) ? $_SESSION['pelanggan_alamat'] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pengiriman | Auraquina</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #fdfbfb; padding: 40px; }
        .form-container { background: white; padding: 40px; border-radius: 12px; max-width: 600px; margin: auto; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        h2 { color: #d4a373; font-family: 'Georgia', serif; text-align: center; margin-bottom: 5px; }
        p.subtitle { text-align: center; color: #777; margin-bottom: 30px; }
        label { font-weight: bold; color: #555; display: block; margin-top: 15px; }
        input, textarea { width: 100%; padding: 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-family: inherit; }
        input:focus, textarea:focus { border-color: #d4a373; outline: none; }
        .btn-submit { background-color: #25D366; color: white; border: none; padding: 15px; width: 100%; border-radius: 8px; font-size: 1.1em; font-weight: bold; cursor: pointer; margin-top: 25px; transition: 0.3s; }
        .btn-submit:hover { background-color: #1ebe5d; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Detail Pengiriman</h2>
        <?php if(isset($_SESSION['pelanggan_nama'])): ?>
            <p class="subtitle">Hai <b><?php echo $_SESSION['pelanggan_nama']; ?></b>, data Anda sudah kami isi otomatis!</p>
        <?php else: ?>
            <p class="subtitle">Silakan lengkapi data pengiriman di bawah ini.</p>
        <?php endif; ?>

        <form action="checkout.php" method="POST">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="<?php echo $nama_default; ?>" placeholder="Masukkan nama Anda" required>
            
            <label>Nomor WhatsApp / HP</label>
            <input type="number" name="nohp" value="<?php echo $nohp_default; ?>" placeholder="Misal: 08123456789" required>
            
            <label>Email</label>
            <input type="email" name="email" value="<?php echo $email_default; ?>" placeholder="email@contoh.com" required>
            
            <label>Alamat Lengkap (Beserta Kodepos)</label>
            <textarea name="alamat" rows="4" placeholder="Nama Jalan, RT/RW, Kecamatan, Kota, Kodepos..." required><?php echo $alamat_default; ?></textarea>
            
            <button type="submit" class="btn-submit">Pesan Sekarang via WhatsApp</button>
        </form>
    </div>
</body>
</html>