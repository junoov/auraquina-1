<?php
session_start();
include 'koneksi.php';
$jumlah_keranjang = isset($_SESSION['keranjang']) ? array_sum($_SESSION['keranjang']) : 0;

// --- LOGIKA FILTER PINTAR (DYNAMIC SQL) ---
$where_clauses = ["1=1"];

// 1. Filter Pencarian Teks
$search_val = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_val = mysqli_real_escape_string($conn, $_GET['search']);
    $where_clauses[] = "name LIKE '%$search_val%'";
}

// 2. Filter Kategori (Mencari di kolom 'kategori', bukan lagi di nama)
$kat_val = isset($_GET['kat']) ? $_GET['kat'] : [];
if (!empty($kat_val)) {
    $kat_queries = [];
    foreach ($kat_val as $k) {
        $k_safe = mysqli_real_escape_string($conn, $k);
        // PERUBAHAN DI SINI: Sekarang mencari ke kolom kategori yang sebenarnya
        $kat_queries[] = "kategori = '$k_safe'"; 
    }
    $where_clauses[] = "(" . implode(" OR ", $kat_queries) . ")";
}

// 3. Filter Harga
$harga_val = isset($_GET['harga']) ? $_GET['harga'] : "";
if ($harga_val == '<300') $where_clauses[] = "price < 300000";
if ($harga_val == '300-500') $where_clauses[] = "price BETWEEN 300000 AND 500000";
if ($harga_val == '500-700') $where_clauses[] = "price BETWEEN 500000 AND 700000";
if ($harga_val == '>700') $where_clauses[] = "price > 700000";

// 4. Urutan (Sorting)
$sort_val = isset($_GET['sort']) ? $_GET['sort'] : "unggulan";
$order_sql = "ORDER BY id DESC"; 
if ($sort_val == 'termurah') $order_sql = "ORDER BY price ASC";
if ($sort_val == 'termahal') $order_sql = "ORDER BY price DESC";
if ($sort_val == 'terbaru')  $order_sql = "ORDER BY id DESC";

$where_sql = implode(" AND ", $where_clauses);
$final_query = "SELECT * FROM products WHERE $where_sql $order_sql";
$res = mysqli_query($conn, $final_query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store | Auraquina</title>
    <link rel="icon" type="image/png" href="img/image_5.png"> <style>
        /* --- PALET WARNA & ANIMASI --- */
        :root { --primary: #d4a373; --bg-soft: #fdfbfb; --pink-soft: #faedef; }
        
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeInPage { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

        body { font-family: 'Segoe UI', sans-serif; margin: 0; background-color: var(--bg-soft); color: #333; overflow-y: scroll; animation: fadeInPage 0.8s ease-out forwards; }

        /* --- HEADER (SERAGAM DENGAN INDEX DENGAN LOGO AQ) --- */
        header { background-color: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); padding: 20px 50px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; }
        
        /* Logo Grafis Cokelat (image_5.png) */
        header h1 { 
            margin: 0; 
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            cursor: pointer; 
            display: flex;
            align-items: center;
        }
        header h1:hover { transform: scale(1.05); }
        header h1 img {
            height: 45px; /* Sesuaikan tinggi logo */
            width: auto;
        }
        
        .nav-item { position: relative; text-decoration: none; color: #555; font-weight: 600; padding-bottom: 5px; display: flex; align-items: center; gap: 8px; transition: color 0.3s ease; cursor: pointer; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9em; }
        .nav-item:hover { color: var(--primary); }
        .nav-item::after { content: ''; position: absolute; width: 0; height: 2px; bottom: 0; left: 0; background-color: var(--primary); transition: width 0.3s ease; }
        .nav-item:hover::after { width: 100%; }
        .nav-item.active { color: var(--primary); }
        .nav-item.active::after { width: 100%; }
        .cart-badge { background: var(--pink-soft); padding: 2px 8px; border-radius: 10px; font-weight: bold; color: #333; }

        /* --- HALAMAN STORE --- */
        .store-page-title { text-align: center; padding: 60px 20px 20px; animation: fadeInUp 0.8s ease-out; }
        .store-page-title h2 { font-family: 'Georgia', serif; font-size: 2.8em; color: #333; letter-spacing: 3px; font-weight: normal; margin: 0; }
        .store-page-title p { color: #888; letter-spacing: 1px; margin-top: 10px; font-size: 1.1em; }

        .store-container { max-width: 1300px; margin: 30px auto 80px; display: flex; gap: 60px; padding: 0 40px; }

        /* SIDEBAR FILTER (Sesuai Referensi Zaafer) */
        .sidebar { width: 240px; flex-shrink: 0; background: #fff; border: 1px solid #eee; border-radius: 10px; height: fit-content; box-shadow: 0 5px 15px rgba(0,0,0,0.02); }
        .filter-box { padding: 20px; border-bottom: 1px solid #eee; }
        .filter-box:last-child { border-bottom: none; }
        
        /* Search Bar */
        .search-input { width: 100%; padding: 10px 15px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; outline: none; transition: 0.3s; }
        .search-input:focus { border-color: var(--primary); }
        .search-input::placeholder { color: #bbb; font-weight: 300; letter-spacing: 1px; }

        .filter-title { font-weight: 600; color: #333; margin-bottom: 15px; font-size: 0.85em; text-transform: uppercase; letter-spacing: 2px; }
        .filter-content { display: flex; flex-direction: column; gap: 12px; font-size: 0.95em; color: #666; font-weight: 300; }
        .filter-content label { display: flex; align-items: center; gap: 10px; cursor: pointer; transition: color 0.2s; }
        .filter-content label:hover { color: var(--primary); }
        .filter-content input { accent-color: var(--primary); cursor: pointer; }

        .size-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; }
        .size-box { border: 1px solid #ddd; text-align: center; padding: 10px 0; border-radius: 5px; cursor: pointer; transition: 0.3s; font-size: 0.9em; color: #777;}
        .size-box:hover { border-color: var(--primary); color: var(--primary); background: var(--pink-soft); }

        /* MAIN CONTENT & PRODUCT GRID */
        .main-content { flex-grow: 1; }
        .store-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; border-bottom: 2px solid var(--pink-soft); padding-bottom: 15px;}
        .store-header h3 { margin: 0; font-family: 'Georgia', serif; color: #444; font-size: 1.5em; font-weight: normal; }
        .sort-select { padding: 10px 15px; border: 1px solid #ddd; border-radius: 5px; outline: none; background: transparent; cursor: pointer; font-size: 0.9em; color: #555;}
        .sort-select:focus { border-color: var(--primary); }

        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 40px; }
        .product-card { background: #fff; border-radius: 10px; text-align: center; opacity: 0; animation: fadeInUp 0.8s forwards; transition: all 0.4s ease; position: relative; overflow: hidden; border: 1px solid #f5f5f5; cursor: pointer; }
        
        /* Animasi berurutan */
        .product-card:nth-child(1) { animation-delay: 0.1s; }
        .product-card:nth-child(2) { animation-delay: 0.2s; }
        .product-card:nth-child(3) { animation-delay: 0.3s; }
        .product-card:nth-child(4) { animation-delay: 0.4s; }

        .product-card:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(212, 163, 115, 0.15); border-color: var(--pink-soft); }

        .slider-container { width: 100%; height: 380px; position: relative; background-color: #f9f9f9; overflow: hidden; }
        .slider-wrapper { width: 100%; height: 100%; position: relative; }
        .slider-wrapper img { width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0; opacity: 0; transition: transform 0.8s ease, opacity 1s ease-in-out; }
        .slider-wrapper img.active { opacity: 1; }
        .product-card:hover img.active { transform: scale(1.08); }

        .product-info { padding: 25px 20px; background: #fff; position: relative; z-index: 2; }
        .product-info h4 { margin: 0 0 10px 0; font-family: 'Georgia', serif; font-size: 1.2em; color: #444; font-weight: normal; }
        .price { color: var(--primary); font-weight: 600; font-size: 1.15em; letter-spacing: 1px; }
        
        .empty-state { text-align: center; padding: 80px 20px; color: #999; width: 100%; grid-column: 1 / -1; font-weight: 300; letter-spacing: 1px; }

        @media (max-width: 900px) { 
            .store-container { flex-direction: column; padding: 0 20px; } 
            .sidebar { width: 100%; } 
        }
    </style>
</head>
<body>

    <header>
        <a href="index.php" style="text-decoration: none;">
            <h1><img src="img/image_5.png" alt="AURAQUINA Logo"></h1>
        </a>
        <nav style="display: flex; align-items: center; gap: 20px;">
            <a href="index.php" class="nav-item">Home</a>
            <a href="store.php" class="nav-item active">Store</a>
            <span style="color: #ddd; margin: 0 5px;">|</span>
            <a onclick="openCart()" class="nav-item" title="Buka Keranjang">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                <span class="cart-badge"><?php echo $jumlah_keranjang; ?></span>
            </a>
            <?php if(isset($_SESSION['pelanggan_id'])): ?>
                <a href="akun.php" class="nav-item" title="Akun Saya">
                    <div style="width: 32px; height: 32px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.9em;">
                        <?php echo substr($_SESSION['pelanggan_nama'], 0, 1); ?>
                    </div>
                </a>
            <?php else: ?>
                <a href="login.php" class="nav-item" title="Login / Register">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                </a>
            <?php endif; ?>
        </nav>
    </header>

    <div class="store-page-title">
        <h2>Koleksi Kami</h2>
        <p>Elegansi dalam Setiap Potongan</p>
    </div>

    <form id="filterForm" action="store.php" method="GET">
        <div class="store-container">
            
            <aside class="sidebar">
                <div class="filter-box">
                    <input type="text" name="search" class="search-input" placeholder="Cari Koleksi..." value="<?php echo $search_val; ?>">
                </div>

                <div class="filter-box">
                    <div class="filter-title">Kategori</div>
                    <div class="filter-content">
                        <label><input type="checkbox" name="kat[]" value="Dress" onchange="this.form.submit()" <?php if(in_array('Dress', $kat_val)) echo 'checked'; ?>> Dress</label>
                        <label><input type="checkbox" name="kat[]" value="Gamis" onchange="this.form.submit()" <?php if(in_array('Gamis', $kat_val)) echo 'checked'; ?>> Gamis</label>
                        <label><input type="checkbox" name="kat[]" value="Abaya" onchange="this.form.submit()" <?php if(in_array('Abaya', $kat_val)) echo 'checked'; ?>> Abaya</label>
                        <label><input type="checkbox" name="kat[]" value="Tunik" onchange="this.form.submit()" <?php if(in_array('Tunik', $kat_val)) echo 'checked'; ?>> Tunik</label>
                    </div>
                </div>

                <div class="filter-box">
                    <div class="filter-title">Rentang Harga</div>
                    <div class="filter-content">
                        <label><input type="radio" name="harga" value="semua" onchange="this.form.submit()" <?php if($harga_val == 'semua' || $harga_val == '') echo 'checked'; ?>> Semua Harga</label>
                        <label><input type="radio" name="harga" value="<300" onchange="this.form.submit()" <?php if($harga_val == '<300') echo 'checked'; ?>> Di bawah Rp 300.000</label>
                        <label><input type="radio" name="harga" value="300-500" onchange="this.form.submit()" <?php if($harga_val == '300-500') echo 'checked'; ?>> Rp 300rb - Rp 500rb</label>
                        <label><input type="radio" name="harga" value="500-700" onchange="this.form.submit()" <?php if($harga_val == '500-700') echo 'checked'; ?>> Rp 500rb - Rp 700rb</label>
                        <label><input type="radio" name="harga" value=">700" onchange="this.form.submit()" <?php if($harga_val == '>700') echo 'checked'; ?>> Di atas Rp 700.000</label>
                    </div>
                </div>

                <div class="filter-box">
                    <div class="filter-title">Size</div>
                    <div class="size-grid">
                        <div class="size-box">S</div>
                        <div class="size-box">M</div>
                        <div class="size-box">L</div>
                        <div class="size-box">XL</div>
                    </div>
                </div>

                <div style="text-align: left; padding: 10px 20px;">
                    <a href="store.php" style="color: #ff6b6b; text-decoration: none; font-size: 0.9em; font-weight: bold; padding: 10px; border: 1px solid #ff6b6b; border-radius: 5px; display: inline-block; transition: 0.3s; width: 100%; text-align: center; box-sizing: border-box;">&#10006; Reset Filter</a>
                </div>
            </aside>

            <main class="main-content">
                <div class="store-header">
                    <h3>Semua Katalog</h3>
                    <select name="sort" class="sort-select" onchange="this.form.submit()">
                        <option value="unggulan" <?php if($sort_val == 'unggulan') echo 'selected'; ?>>Urutkan: Unggulan</option>
                        <option value="terbaru" <?php if($sort_val == 'terbaru') echo 'selected'; ?>>Terbaru</option>
                        <option value="termurah" <?php if($sort_val == 'termurah') echo 'selected'; ?>>Harga Terendah</option>
                        <option value="termahal" <?php if($sort_val == 'termahal') echo 'selected'; ?>>Harga Tertinggi</option>
                    </select>
                </div>

                <div class="product-grid">
                    <?php
                    if (mysqli_num_rows($res) > 0) {
                        while($row = mysqli_fetch_assoc($res)) {
                            $id_p = $row['id'];
                            $imgs = mysqli_query($conn, "SELECT * FROM product_images WHERE product_id = '$id_p'");
                    ?>
                    <div class="product-card" onclick="window.location.href='detail.php?id=<?php echo $row['id']; ?>'" title="Lihat <?php echo $row['name']; ?>">
                        <div class="slider-container" id="slider-<?php echo $id_p; ?>">
                            <div class="slider-wrapper">
                                <?php 
                                $i = 0;
                                if(mysqli_num_rows($imgs) > 0) {
                                    while($img = mysqli_fetch_assoc($imgs)) { 
                                        $active_class = ($i == 0) ? 'active' : '';
                                        echo "<img src='img/{$img['image_url']}' class='{$active_class}'>";
                                        $i++;
                                    } 
                                } else {
                                    echo "<img src='img/{$row['image_url']}' class='active'>";
                                }
                                ?>
                            </div>
                        </div>
                        <div class="product-info">
                            <h4><?php echo $row['name']; ?></h4>    
                            <div class="price">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></div>
                        </div>
                    </div>
                    <?php 
                        } 
                    } else {
                        echo "<div class='empty-state'>
                                <h3>Koleksi Tidak Ditemukan</h3>
                                <p>Coba gunakan kata kunci lain atau hapus beberapa filter pencarian.</p>
                              </div>";
                    }
                    ?>
                </div>
            </main>

        </div>
    </form>

    <script>
    document.querySelectorAll('.slider-container').forEach(slider => {
        let images = slider.querySelectorAll('img');
        let currentIndex = 0;
        if (images.length > 1) {
            setInterval(() => {
                images[currentIndex].classList.remove('active');
                currentIndex = (currentIndex + 1) % images.length;
                images[currentIndex].classList.add('active');
            }, 3000);
        }
    });
    </script>

    <?php include 'cart_drawer.php'; ?>
    <?php include 'footer.php'; ?>

</body>
</html>