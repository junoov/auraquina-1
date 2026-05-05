<?php
session_start();
include 'koneksi.php';

// Proses Tambah Produk & Galeri
if (isset($_POST['submit'])) {
    $name = $_POST['name']; 
    $kategori = $_POST['kategori']; // MENANGKAP DATA KATEGORI
    $price = $_POST['price']; 
    $stock = $_POST['stock'];
    $description = $_POST['description'];
    
    // Pecah input gambar berdasarkan koma
    $images = explode(',', $_POST['image_urls']);
    $main_image = trim($images[0]); 

    // UPDATE: Memasukkan kategori ke database
    $sql = "INSERT INTO products (name, kategori, price, stock, description, image_url) VALUES ('$name', '$kategori', '$price', '$stock', '$description', '$main_image')";
    
    if (mysqli_query($conn, $sql)) {
        $product_id = mysqli_insert_id($conn);
        foreach ($images as $img) {
            $img = trim($img);
            if(!empty($img)){
                mysqli_query($conn, "INSERT INTO product_images (product_id, image_url) VALUES ('$product_id', '$img')");
            }
        }
        echo "<script>alert('Produk berhasil ditambahkan!'); location='admin.php';</script>";
    } else {
        echo "<script>alert('Gagal: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Produk | Auraquina</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; margin: 0; display: flex; }
        .sidebar { width: 250px; background: #333; color: white; height: 100vh; padding: 20px; position: fixed; }
        .main-content { margin-left: 250px; padding: 40px; width: 100%; }
        .form-container { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        input, textarea, select { width: 100%; padding: 10px; margin-top: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-family: inherit;}
        button { background: #d4a373; color: white; border: none; padding: 15px; width: 100%; border-radius: 8px; cursor: pointer; margin-top: 20px; font-weight:bold; transition: 0.3s;}
        button:hover { background: #c39262; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2 style="color:#d4a373;">AURAQUINA</h2>
        <a href="admin_dashboard.php" style="color:white; text-decoration:none; display:block; padding:10px;">🏠 Dashboard</a>
        <a href="admin.php" style="color:#d4a373; text-decoration:none; display:block; padding:10px;">👗 Kelola Produk</a>
        <a href="index.php" target="_blank" style="color:white; text-decoration:none; display:block; padding:10px;">🌐 Lihat Toko</a>
    </div>

    <div class="main-content">
        <div class="form-container">
            <h2>Tambah Produk Baru</h2>
            <form method="POST">
                <input type="text" name="name" placeholder="Nama Produk (Misal: Bryna Dress)" required>
                
                <select name="kategori" required>
                    <option value="" disabled selected>-- Pilih Kategori --</option>
                    <option value="Dress">Dress</option>
                    <option value="Gamis">Gamis</option>
                    <option value="Abaya">Abaya</option>
                    <option value="Tunik">Tunik</option>
                </select>

                <input type="number" name="price" placeholder="Harga (Rp)" required>
                <input type="number" name="stock" placeholder="Stok" required>
                <textarea name="description" placeholder="Deskripsi Singkat" rows="4"></textarea>
                <input type="text" name="image_urls" placeholder="Nama File Gambar (Pisahkan koma: gbr1.jpg, gbr2.jpg)" required>
                
                <button type="submit" name="submit">Simpan Produk</button>
            </form>
        </div>

        <div style="margin-top:40px; background:white; padding:20px; border-radius:12px;">
            <h3>Daftar Produk</h3>
            <table width="100%" border="1" style="border-collapse:collapse; text-align:left;">
                <tr style="background:#f4f7f6;">
                    <th style="padding:10px;">Nama</th>
                    <th style="padding:10px;">Kategori</th>
                    <th style="padding:10px;">Harga</th>
                    <th style="padding:10px;">Stok</th>
                    <th style="padding:10px;">Aksi</th>
                </tr>
                <?php
                $q = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
                while($r = mysqli_fetch_assoc($q)){
                    echo "<tr>
                        <td style='padding:10px;'>{$r['name']}</td>
                        <td style='padding:10px; color:#d4a373; font-weight:bold;'>".($r['kategori'] ?? 'Belum ada')."</td>
                        <td style='padding:10px;'>Rp ".number_format($r['price'])."</td>
                        <td style='padding:10px;'>{$r['stock']}</td>
                        <td style='padding:10px;'>
                            <a href='edit_produk.php?id={$r['id']}' style='color:blue;'>Edit</a>
                        </td>
                    </tr>";
                }
                ?>
            </table>
        </div>
    </div>
</body>
</html>