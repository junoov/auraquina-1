<?php
session_start();
include 'koneksi.php';

// LOGIKA UPDATE STATUS (Taruh di paling atas)
if (isset($_GET['update_status'])) {
    $id_order = $_GET['id'];
    $status_baru = $_GET['status'];
    mysqli_query($conn, "UPDATE orders SET status_order = '$status_baru' WHERE id = '$id_order'");
    echo "<script>location='admin_dashboard.php';</script>";
}

// Ambil Total Pendapatan
$q_omzet = mysqli_query($conn, "SELECT SUM(total_bayar) as total FROM orders");
$row_omzet = mysqli_fetch_assoc($q_omzet);
$total_omzet = $row_omzet['total'];

// Ambil Jumlah Pesanan
$q_orders = mysqli_query($conn, "SELECT COUNT(*) as jml FROM orders");
$row_orders = mysqli_fetch_assoc($q_orders);

// Ambil Jumlah Pelanggan
$q_cust = mysqli_query($conn, "SELECT COUNT(*) as jml FROM customers");
$row_cust = mysqli_fetch_assoc($q_cust);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | Auraquina</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; margin: 0; display: flex; }
        .sidebar { width: 250px; background: #333; color: white; height: 100vh; padding: 20px; position: fixed; }
        .sidebar h2 { font-family: 'Georgia', serif; color: #d4a373; text-align: center; }
        .sidebar a { display: block; color: #bbb; padding: 15px; text-decoration: none; transition: 0.3s; border-radius: 8px; }
        .sidebar a:hover, .sidebar a.active { background: #444; color: white; }
        
        .main-content { margin-left: 250px; padding: 40px; width: 100%; }
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); text-align: center; }
        .stat-card h3 { margin: 0; color: #777; font-size: 0.9em; text-transform: uppercase; }
        .stat-card p { margin: 10px 0 0; font-size: 1.8em; font-weight: bold; color: #333; }
        
        .table-container { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid #eee; color: #d4a373; }
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 0.9em; }
        .status { padding: 5px 10px; border-radius: 20px; font-size: 0.8em; font-weight: bold; }
        .status-pending { background: #fff4e5; color: #ff9800; }
        .status-proses { background: #e0f2fe; color: #0284c7; }
        .status-dikirim { background: #fef9c3; color: #a16207; }
        .status-selesai { background: #dcfce7; color: #166534; }
        .select-status {
        padding: 5px;
        border-radius: 5px;
        border: 1px solid #ddd;
        font-size: 0.8em;
        cursor: pointer;
        }
    </style>

</head>
<body>
    <div class="sidebar">
        <h2>AURAQUINA</h2>
        <a href="admin_dashboard.php" class="active">🏠 Dashboard</a>
        <a href="admin.php">👗 Kelola Produk</a>
        <a href="index.php" target="_blank">🌐 Lihat Toko</a>
        <a href="logout.php" style="margin-top: 50px; color: #ff6b6b;">🚪 Logout</a>
    </div>

    <div class="main-content">
        <h1 style="margin-bottom: 30px; color: #444;">Ringkasan Bisnis</h1>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Pendapatan</h3>
                <p>Rp <?php echo number_format($total_omzet, 0, ',', '.'); ?></p>
            </div>
            <div class="stat-card">
                <h3>Pesanan Masuk</h3>
                <p><?php echo $row_orders['jml']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Pelanggan</h3>
                <p><?php echo $row_cust['jml']; ?></p>
            </div>
        </div>

        <div class="table-container">
            <h2 style="margin-top: 0; font-size: 1.2em; color: #555;">Pesanan Terbaru</h2>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th>Ubah Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
                    while($row = mysqli_fetch_assoc($orders)) {
                        // Menentukan class warna berdasarkan status
                        $s = strtolower($row['status_order']);
                        $class = "status-pending";
                        if($s == 'diproses') $class = "status-proses";
                        if($s == 'dikirim') $class = "status-dikirim";
                        if($s == 'selesai') $class = "status-selesai";
                    ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($row['tanggal_order'])); ?></td>
                            <td><?php echo $row['nama_penerima']; ?></td>
                            <td>Rp <?php echo number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                            <td><span class="status <?php echo $class; ?>"><?php echo $row['status_order']; ?></span></td>
                            <td>
                                <select class="select-status" onchange="location='admin_dashboard.php?update_status=1&id=<?php echo $row['id']; ?>&status=' + this.value">
                                    <option value="" disabled selected>Pilih...</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Diproses">Diproses</option>
                                    <option value="Dikirim">Dikirim</option>
                                    <option value="Selesai">Selesai</option>
                                </select>
                            </td>
                            <td>
                                <button onclick="alert('Detail Pesanan:\n<?php echo str_replace(["\r", "\n"], " ", $row['detail_produk']); ?>')" style="cursor:pointer; border:1px solid #d4a373; background:none; color:#d4a373; padding:5px 10px; border-radius:5px;">Detail</button>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>