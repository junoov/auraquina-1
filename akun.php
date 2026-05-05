<<?php
session_start();

include 'koneksi.php';

if (!isset($_SESSION['pelanggan_id'])) {
    header("Location: login.php");
    exit();
}

$id_cust = $_SESSION['pelanggan_id'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Akun Saya | Auraquina</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #faedef; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 30px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .profile-section { text-align: center; border-bottom: 2px solid #faedef; padding-bottom: 20px; margin-bottom: 30px; }
        .profile-img { width: 60px; height: 60px; background: #d4a373; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5em; margin: 0 auto 10px; font-weight: bold; }
        h3 { color: #d4a373; margin-top: 30px; border-left: 4px solid #d4a373; padding-left: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 0.9em; }
        table th { background: #fdfbfb; color: #d4a373; text-align: left; padding: 12px; border-bottom: 2px solid #faedef; }
        table td { padding: 12px; border-bottom: 1px solid #eee; }
        .status-badge { background: #e9edc9; color: #606c38; padding: 4px 8px; border-radius: 5px; font-size: 0.8em; font-weight: bold; }
        .btn-logout { color: #ff4d4d; text-decoration: none; font-weight: bold; font-size: 0.9em; }
        
        .container { 
            animation: slideUp 0.6s ease-out; 
        }
        @keyframes slideUp { 
            from { opacity: 0; transform: translateY(20px); } 
            to { opacity: 1; transform: translateY(0); } 
        }
        tr { transition: 0.3s; }
        tr:hover { background-color: #fff9f9; transform: scale(1.01); }
        .status-badge { animation: pulse 2s infinite; }
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.7; }
            100% { opacity: 1; }
        }

        /* Warna-warni Status Badge */
        .status-badge.status-pending { background: #fff4e5; color: #ff9800; border: 1px solid #ff9800; }
        .status-badge.status-proses { background: #e0f2fe; color: #0284c7; border: 1px solid #0284c7; }
        .status-badge.status-dikirim { background: #fef9c3; color: #a16207; border: 1px solid #a16207; }
        .status-badge.status-selesai { background: #dcfce7; color: #166534; border: 1px solid #166534; }
    </style>
</head>
<body>
    <div class="container">
        <div style="text-align: right;"><a href="index.php" style="text-decoration: none; color: #d4a373;">&larr; Beranda</a></div>
        
        <div class="profile-section">
            <div class="profile-img">
                <?php echo isset($_SESSION['pelanggan_nama']) ? substr($_SESSION['pelanggan_nama'], 0, 1) : '?'; ?>
            </div>

            <h2 style="margin:0;">
                <?php echo $_SESSION['pelanggan_nama'] ?? 'Guest'; ?>
            </h2>

            <p style="color: #777; margin: 5px 0;">
                <?php echo $_SESSION['pelanggan_email'] ?? '-'; ?>
            </p>

            <a href="logout.php" class="btn-logout" onclick="return confirm('Keluar akun?')">Logout</a>
        </div>

        <h3>Riwayat Pesanan Anda</h3>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $ambil = mysqli_query($conn, "SELECT * FROM orders WHERE customer_id = '$id_cust' ORDER BY id DESC");
                if (mysqli_num_rows($ambil) == 0) {
                    echo "<tr><td colspan='4' style='text-align:center; color:#999;'>Belum ada pesanan.</td></tr>";
                }
                while($pecah = mysqli_fetch_assoc($ambil)) {
                ?>
                <tr>
                    <td><?php echo date('d M Y', strtotime($pecah['tanggal_order'])); ?></td>
                    <td>Rp <?php echo number_format($pecah['total_bayar']); ?></td>
                    
                    <td>
                        <?php 
                        $s = strtolower($pecah['status_order']);
                        $class = "status-pending";
                        if($s == 'diproses') $class = "status-proses";
                        if($s == 'dikirim') $class = "status-dikirim";
                        if($s == 'selesai') $class = "status-selesai";
                        ?>
                        <span class="status-badge <?php echo $class; ?>"><?php echo $pecah['status_order']; ?></span>
                    </td>
                    
                    <td>
                        <button onclick="alert('Detail Pesanan:\n<?php echo str_replace(array('\r', '\n'), ' ', $pecah['detail_produk']); ?>')" style="cursor:pointer; background:none; border:1px solid #d4a373; color:#d4a373; border-radius:4px;">Lihat Detail</button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>