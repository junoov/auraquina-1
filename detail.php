<?php
session_start();
include 'koneksi.php';

// PENGAMAN: Jika tidak ada ID baju di URL, otomatis kembalikan ke Beranda
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$sql = "SELECT * FROM products WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "<script>alert('Produk tidak ditemukan!'); location='index.php';</script>";
    exit();
}

$jumlah_keranjang = isset($_SESSION['keranjang']) ? array_sum($_SESSION['keranjang']) : 0;

// AMBIL SEMUA GAMBAR GALERI
$img_array = [];
$imgs = mysqli_query($conn, "SELECT image_url FROM product_images WHERE product_id='$id'");
if (mysqli_num_rows($imgs) > 0) {
    while($img = mysqli_fetch_assoc($imgs)) {
        $img_array[] = $img['image_url'];
    }
} else {
    // Fallback jika belum punya galeri, pakai gambar utama
    $img_array[] = $row['image_url'];
}
// Ubah array PHP menjadi format yang bisa dibaca JavaScript
$img_json = json_encode($img_array);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $row['name']; ?> | Auraquina</title>
    <style>
        /* --- ANIMASI & DASAR --- */
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background-color: #fdfbfb; color: #333; }

        /* --- HEADER --- */
        header { background-color: #fff; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100; }
        .header-left { display: flex; align-items: center; }
        .btn-back { font-size: 24px; text-decoration: none; color: #aaa; margin-right: 20px; transition: 0.3s; }
        .btn-back:hover { color: #d4a373; transform: translateX(-5px); }
        header h1 { margin: 0; font-family: 'Georgia', serif; color: #d4a373; font-size: 24px; letter-spacing: 1px; }
        nav a { text-decoration: none; color: #d4a373; display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .cart-badge { background: #faedef; padding: 2px 10px; border-radius: 20px; font-weight: bold; font-size: 0.9em; transition: 0.3s; }

        /* --- DETAIL LAYOUT --- */
        .container { max-width: 1100px; margin: 50px auto; display: flex; gap: 50px; padding: 20px; animation: fadeIn 0.8s ease-out; }
        .image-section { flex: 1; max-width: 500px; }
        .info-section { flex: 1; }

        /* --- GALERI GAMBAR MANUAL --- */
        .gallery-container { position: relative; width: 100%; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); background: #fff; }
        .main-img { width: 100%; height: 550px; object-fit: cover; cursor: zoom-in; transition: opacity 0.3s ease; display: block; }
        
        /* Tombol Kiri Kanan */
        .nav-btn { position: absolute; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,0.8); border: none; width: 45px; height: 45px; border-radius: 50%; font-size: 20px; color: #555; cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,0.1); transition: 0.3s; display: flex; align-items: center; justify-content: center; z-index: 2; }
        .nav-btn:hover { background: #d4a373; color: white; }
        .btn-prev { left: 15px; }
        .btn-next { right: 15px; }

        /* Gambar Kecil (Thumbnail) */
        .thumb-container { display: flex; gap: 12px; margin-top: 20px; overflow-x: auto; padding-bottom: 10px; }
        .thumb-img { width: 80px; height: 80px; object-fit: cover; border-radius: 10px; cursor: pointer; opacity: 0.5; transition: 0.3s; border: 2px solid transparent; }
        .thumb-img:hover { opacity: 0.8; }
        .thumb-img.active { opacity: 1; border-color: #d4a373; transform: translateY(-2px); }

        /* --- LIGHTBOX (ZOOM GAMBAR) --- */
        .lightbox { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 9999; justify-content: center; align-items: center; flex-direction: column; opacity: 0; transition: opacity 0.3s; }
        .lightbox.show { display: flex; opacity: 1; }
        .lightbox img { max-width: 90%; max-height: 85vh; object-fit: contain; border-radius: 10px; box-shadow: 0 10px 40px rgba(0,0,0,0.5); }
        .lightbox-close { position: absolute; top: 20px; right: 30px; color: white; font-size: 40px; cursor: pointer; transition: 0.3s; }
        .lightbox-close:hover { color: #d4a373; transform: rotate(90deg); }

        /* --- INFO PRODUK --- */
        .info-section h2 { font-family: 'Georgia', serif; font-size: 2.5em; margin-top: 0; color: #444; }
        .price { font-size: 1.8em; color: #d4a373; font-weight: bold; margin: 20px 0; }
        .description { line-height: 1.6; color: #666; margin-bottom: 30px; }
        label { font-weight: bold; display: block; margin-bottom: 8px; color: #555; }
        select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: #fff; margin-bottom: 20px; font-size: 1em; outline: none; transition: 0.3s; }
        select:focus { border-color: #d4a373; box-shadow: 0 0 8px rgba(212, 163, 115, 0.2); }
        .btn-add-cart { background-color: #333; color: white; border: none; padding: 18px; width: 100%; border-radius: 10px; font-size: 1.1em; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-add-cart:hover { background-color: #d4a373; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(212, 163, 115, 0.3); }

        @media (max-width: 768px) { .container { flex-direction: column; } .main-img { height: 400px; } }
    </style>
</head>
<body>

    <header>
        <div class="header-left">
            <a href="index.php" class="btn-back" title="Kembali">&#8592;</a>
            <a href="index.php" style="text-decoration: none;"><h1>AURAQUINA</h1></a>
        </div>
        <nav>
            <a onclick="openCart()" title="Buka Keranjang">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                <span class="cart-badge"><?php echo $jumlah_keranjang; ?></span>
            </a>
        </nav>
    </header>

    <div class="container">
        <div class="image-section">
            <div class="gallery-container">
                <?php if(count($img_array) > 1): ?>
                    <button class="nav-btn btn-prev" onclick="slideImg(-1)">&#10094;</button>
                    <button class="nav-btn btn-next" onclick="slideImg(1)">&#10095;</button>
                <?php endif; ?>
                
                <img id="mainImage" src="img/<?php echo $img_array[0]; ?>" class="main-img" onclick="openLightbox()" title="Klik untuk memperbesar">
            </div>

            <?php if(count($img_array) > 1): ?>
            <div class="thumb-container">
                <?php foreach($img_array as $index => $img): ?>
                    <img src="img/<?php echo $img; ?>" class="thumb-img <?php echo ($index == 0) ? 'active' : ''; ?>" onclick="setMainImage(<?php echo $index; ?>)">
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="info-section">
            <h2><?php echo $row['name']; ?></h2>
            <div class="price">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></div>
            <p class="description"><?php echo nl2br($row['description']); ?></p>
            <p style="color: #999; font-size: 0.9em; margin-bottom: 20px;">Stok tersedia: <b><?php echo $row['stock']; ?></b> pcs</p>

            <form action="beli.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                
                <label>Pilih Warna</label>
                <select name="warna" required>
                    <option value="" disabled selected>-- Pilih Warna --</option>
                    <option value="Hitam">Hitam</option>
                    <option value="Putih">Putih</option>
                    <option value="Mocca">Mocca</option>
                    <option value="Sage Green">Sage Green</option>
                    <option value="Dusty Pink">Dusty Pink</option>
                </select>

                <label>Pilih Ukuran</label>
                <select name="ukuran" required>
                    <option value="" disabled selected>-- Pilih Ukuran --</option>
                    <option value="S">S</option>
                    <option value="M">M</option>
                    <option value="L">L</option>
                    <option value="XL">XL</option>
                </select>

                <button type="submit" class="btn-add-cart">Tambah ke Keranjang</button>
            </form>
        </div>
    </div>

    <div id="lightbox" class="lightbox">
        <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
        
        <?php if(count($img_array) > 1): ?>
            <div style="position:absolute; top:50%; width:100%; display:flex; justify-content:space-between; padding:0 50px; box-sizing:border-box; transform:translateY(-50%); pointer-events:none;">
                <button class="nav-btn" style="position:relative; pointer-events:auto; transform:none; top:0; left:0;" onclick="slideImg(-1)">&#10094;</button>
                <button class="nav-btn" style="position:relative; pointer-events:auto; transform:none; top:0; right:0;" onclick="slideImg(1)">&#10095;</button>
            </div>
        <?php endif; ?>

        <img id="lightboxImage" src="">
    </div>

    <script>
        // Data gambar dari PHP
        const images = <?php echo $img_json; ?>;
        let currentIndex = 0;
        
        const mainImg = document.getElementById('mainImage');
        const thumbImgs = document.querySelectorAll('.thumb-img');
        const lightbox = document.getElementById('lightbox');
        const lightboxImg = document.getElementById('lightboxImage');

        // Fungsi mengubah gambar utama
        function setMainImage(index) {
            currentIndex = index;
            
            // Efek Fade (Hilang sebentar lalu muncul)
            mainImg.style.opacity = 0;
            setTimeout(() => {
                mainImg.src = 'img/' + images[currentIndex];
                mainImg.style.opacity = 1;
            }, 150); // Kecepatan transisi

            // Update status gambar kecil (Thumbnail) yang aktif
            thumbImgs.forEach((thumb, i) => {
                if (i === currentIndex) {
                    thumb.classList.add('active');
                } else {
                    thumb.classList.remove('active');
                }
            });

            // Jika pop-up zoom sedang terbuka, otomatis ganti juga gambarnya
            if (lightbox.classList.contains('show')) {
                lightboxImg.src = 'img/' + images[currentIndex];
            }
        }

        // Fungsi tombol Kiri/Kanan
        function slideImg(direction) {
            let newIndex = currentIndex + direction;
            
            // Logika berputar (Jika gambar terakhir di-next, kembali ke awal)
            if (newIndex < 0) newIndex = images.length - 1;
            if (newIndex >= images.length) newIndex = 0;
            
            setMainImage(newIndex);
        }

        // Fungsi Buka Zoom (Lightbox)
        function openLightbox() {
            lightboxImg.src = 'img/' + images[currentIndex];
            lightbox.classList.add('show');
        }

        // Fungsi Tutup Zoom (Lightbox)
        function closeLightbox() {
            lightbox.classList.remove('show');
        }

        // Tutup Lightbox kalau area gelap di luar gambar diklik
        lightbox.addEventListener('click', function(e) {
            if (e.target !== lightboxImg && !e.target.classList.contains('nav-btn')) {
                closeLightbox();
            }
        });
    </script>

    <?php include 'cart_drawer.php'; ?>
    <?php include 'footer.php'; ?>
</body>
</html>