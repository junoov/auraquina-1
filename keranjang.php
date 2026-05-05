<?php
session_start();
include 'koneksi.php';

if (empty($_SESSION['keranjang'])) {
    echo "<script>alert('Keranjang belanja masih kosong, yuk pilih dress dulu!');</script>";
    echo "<script>location='index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja | Auraquina</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #fdfbfb; padding: 40px; }
        .cart-container { background: white; padding: 30px; border-radius: 8px; max-width: 800px; margin: auto; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h2 { color: #d4a373; font-family: 'Georgia', serif; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; text-align: center; }
        th, td { padding: 15px; border-bottom: 1px solid #ddd; }
        th { background-color: #faedef; color: #555; }
        td:first-child { text-align: left; } /* Nama produk rata kiri */
        .total-row { font-weight: bold; font-size: 1.2em; color: #d4a373; text-align: right; }
        .btn { padding: 10px 20px; border-radius: 5px; text-decoration: none; color: white; display: inline-block; margin-top: 20px; font-size: 0.9em; }
        .btn-back { background-color: #777; }
        .btn-checkout { background-color: #25D366; float: right; font-size: 1em; }
        .btn-hapus { background-color: #e74c3c; padding: 5px 10px; border-radius: 3px; }
        .btn-hapus:hover { background-color: #c0392b; }
        
        /* Tombol Plus Minus */
        .btn-qty { background-color: #eee; color: #333; padding: 5px 12px; text-decoration: none; border-radius: 3px; font-weight: bold; font-size: 1.1em; }
        .btn-qty:hover { background-color: #ddd; }
        .qty-angka { margin: 0 15px; font-weight: bold; font-size: 1.1em; }
    </style>
</head>
<body>

    <div class="cart-container">
        <h2>Keranjang Belanja Anda</h2>
        
        <table>
            <thead>
                <tr>
                    <th style="text-align: left;">Nama Dress</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total_belanja = 0;
                foreach ($_SESSION['keranjang'] as $id_produk => $jumlah) {
                    $sql = "SELECT * FROM products WHERE id = '$id_produk'";
                    $result = mysqli_query($conn, $sql);
                    $row = mysqli_fetch_assoc($result);

                    $subtotal = $row['price'] * $jumlah;
                    $total_belanja += $subtotal;
                ?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td>Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></td>
                    <td>
                        <a href="ubah_keranjang.php?id=<?php echo $id_produk; ?>&aksi=kurang" class="btn-qty">-</a>
                        <span class="qty-angka"><?php echo $jumlah; ?></span>
                        <a href="ubah_keranjang.php?id=<?php echo $id_produk; ?>&aksi=tambah" class="btn-qty">+</a>
                    </td>
                    <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                    <td>
                        <a href="hapus_keranjang.php?id=<?php echo $id_produk; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus dress ini dari keranjang?');">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="total-row">Total Keseluruhan:</td>
                    <td colspan="2" style="text-align: left; font-weight: bold; font-size: 1.2em; color: #d4a373;">Rp <?php echo number_format($total_belanja, 0, ',', '.'); ?></td>
                </tr>
            </tfoot>
        </table>

        <a href="index.php" class="btn btn-back">Lanjut Belanja</a>
        <a href="checkout.php" class="btn btn-checkout">Checkout via WhatsApp</a>
    </div>

</body>
</html>