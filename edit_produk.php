<?php
include 'koneksi.php';
if (!isset($_GET['id'])) { header("Location: admin.php"); exit(); }
$id = $_GET['id'];

// Proses Update
if (isset($_POST['update'])) {
    $name = $_POST['name']; 
    $kategori = $_POST['kategori']; // Tangkap Kategori
    $price = $_POST['price']; 
    $stock = $_POST['stock'];
    $description = $_POST['description']; 
    
    $images = explode(',', $_POST['image_url']);
    $main_image = trim($images[0]); 

    // Tambahkan field kategori di Query Update
    $sql = "UPDATE products SET name='$name', kategori='$kategori', price='$price', stock='$stock', description='$description', image_url='$main_image' WHERE id='$id'";
    mysqli_query($conn, $sql);

    mysqli_query($conn, "DELETE FROM product_images WHERE product_id='$id'");
    foreach ($images as $img) {
        $img = trim($img);
        if (!empty($img)) { mysqli_query($conn, "INSERT INTO product_images (product_id, image_url) VALUES ('$id', '$img')"); }
    }
    echo "<script>alert('Produk berhasil diperbarui!'); location='admin.php';</script>";
}

$q = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$row = mysqli_fetch_assoc($q);
$kat_saat_ini = $row['kategori'] ?? '';

$q_img = mysqli_query($conn, "SELECT image_url FROM product_images WHERE product_id='$id'");
$img_arr = [];
while($r_img = mysqli_fetch_assoc($q_img)){ $img_arr[] = $r_img['image_url']; }
$tampil_gambar = (count($img_arr) > 0) ? implode(', ', $img_arr) : $row['image_url'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk | Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #faedef; padding: 40px; }
        .admin-container { background: white; padding: 30px; border-radius: 8px; max-width: 500px; margin: auto; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        label { font-weight: bold; color: #555; display: block; margin-top: 15px; font-size: 0.9em;}
        input, textarea, select { width: 100%; padding: 10px; margin-top: 5px; margin-bottom: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #3498db; color: white; border: none; padding: 12px; width: 100%; cursor: pointer; border-radius: 5px; font-size: 1.1em; margin-top: 20px;}
    </style>
</head>
<body>
    <div class="admin-container">
        <h2 style="text-align:center; color:#555; margin-top:0;">Edit Produk</h2>
        <form method="POST" action="">
            <label>Nama Dress:</label>
            <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
            
            <label>Kategori:</label>
            <select name="kategori" required>
                <option value="Dress" <?php if($kat_saat_ini == 'Dress') echo 'selected'; ?>>Dress</option>
                <option value="Gamis" <?php if($kat_saat_ini == 'Gamis') echo 'selected'; ?>>Gamis</option>
                <option value="Abaya" <?php if($kat_saat_ini == 'Abaya') echo 'selected'; ?>>Abaya</option>
                <option value="Tunik" <?php if($kat_saat_ini == 'Tunik') echo 'selected'; ?>>Tunik</option>
            </select>

            <label>Harga (Rp):</label>
            <input type="number" name="price" value="<?php echo $row['price']; ?>" required>
            <label>Jumlah Stok:</label>
            <input type="number" name="stock" value="<?php echo $row['stock']; ?>" required>
            <label>Deskripsi Singkat:</label>
            <textarea name="description" rows="4" required><?php echo $row['description']; ?></textarea>
            
            <label>Nama File Gambar:</label>
            <input type="text" name="image_url" value="<?php echo $tampil_gambar; ?>" required>
            
            <button type="submit" name="update">Simpan Perubahan</button>
            <a href="admin.php" style="display:block; text-align:center; margin-top:15px; color:#777; text-decoration:none;">Batal & Kembali</a>
        </form>
    </div>
</body>
</html>