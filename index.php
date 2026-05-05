<?php
session_start();
include 'koneksi.php';
$jumlah_keranjang = isset($_SESSION['keranjang']) ? array_sum($_SESSION['keranjang']) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auraquina | Elegansi dalam Setiap Balutan</title>
    <link rel="icon" type="image/png" href="img/image_5.png">
    <style>
        /* --- PALET WARNA & ANIMASI --- */
        :root { --primary: #d4a373; --bg-soft: #fdfbfb; --pink-soft: #faedef; }
        
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeInDown { from { opacity: 0; transform: translateY(-30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeInPage { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

        /* --- DESAIN DASAR --- */
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background-color: var(--bg-soft); color: #333; overflow-x: hidden; scroll-behavior: smooth; overflow-y: scroll; animation: fadeInPage 0.8s ease-out forwards; }

        /* --- HEADER & NAVIGASI --- */
        header { background-color: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); padding: 20px 50px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; }
        
        /* Logo Grafis Cokelat (image_5.png) */
        header h1 { margin: 0; transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); cursor: pointer; display: flex; align-items: center; }
        header h1:hover { transform: scale(1.05); }
        header h1 img { height: 45px; width: auto; } /* Sesuaikan tinggi logo di sini */
        
        .nav-item { position: relative; text-decoration: none; color: #555; font-weight: 600; font-size: 1.05em; padding-bottom: 5px; display: flex; align-items: center; gap: 8px; transition: color 0.3s ease; cursor: pointer; text-transform: uppercase; letter-spacing: 1px; font-size: 0.9em; }
        .nav-item:hover { color: var(--primary); }
        .nav-item::after { content: ''; position: absolute; width: 0; height: 2px; bottom: 0; left: 0; background-color: var(--primary); transition: width 0.3s ease; }
        .nav-item:hover::after { width: 100%; }
        .nav-item.active { color: var(--primary); }
        .nav-item.active::after { width: 100%; }
        .cart-badge { background: var(--pink-soft); padding: 2px 8px; border-radius: 10px; font-weight: bold; color: #333; }

        /* --- HERO BANNER (SUPER ELEGAN) --- */
        .hero { 
            position: relative;
            height: 85vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.2)), url('https://images.unsplash.com/photo-1490481651871-ab68de25d43d?q=80&w=2070&auto=format&fit=crop') center/cover no-repeat;
            border-bottom-left-radius: 40px;
            border-bottom-right-radius: 40px;
            margin-bottom: 50px;
            animation: fadeInDown 1s ease-out;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .hero h2 { font-size: 3.5em; font-family: 'Georgia', serif; letter-spacing: 4px; margin-bottom: 10px; animation: fadeInUp 1s ease-out forwards; opacity: 0; animation-delay: 0.3s; text-transform: uppercase; font-weight: normal; }
        .hero p { font-size: 1.2em; font-weight: 300; letter-spacing: 2px; margin-bottom: 40px; animation: fadeInUp 1s ease-out forwards; opacity: 0; animation-delay: 0.6s; }
        
        .btn-hero {
            padding: 16px 45px;
            background: transparent;
            color: white;
            border: 1px solid white;
            font-size: 1em;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-decoration: none;
            transition: all 0.4s ease;
            animation: fadeInUp 1s ease-out forwards;
            opacity: 0;
            animation-delay: 0.9s;
            border-radius: 4px;
        }
        .btn-hero:hover { background: white; color: #333; }

        /* --- JUDUL SECTION --- */
        .section-title { text-align: center; font-family: 'Georgia', serif; font-size: 2.2em; color: #333; margin: 80px 0 20px; letter-spacing: 2px; position: relative; font-weight: normal;}
        .section-title::after { content: ''; display: block; width: 60px; height: 2px; background: var(--primary); margin: 15px auto 0; }

        /* --- GRID PRODUK --- */
        .product-grid { display: flex; justify-content: center; gap: 40px; padding: 20px 60px 80px; flex-wrap: wrap; perspective: 1000px; }
        .product-card { background: #fff; border-radius: 10px; width: 280px; text-align: center; box-shadow: 0 5px 20px rgba(0,0,0,0.03); opacity: 0; animation: fadeInUp 0.8s forwards; transition: all 0.4s ease; position: relative; overflow: hidden; border: 1px solid #f5f5f5; cursor: pointer; }
        
        .product-card:nth-child(1) { animation-delay: 0.1s; }
        .product-card:nth-child(2) { animation-delay: 0.3s; }
        .product-card:nth-child(3) { animation-delay: 0.5s; }
        .product-card:nth-child(4) { animation-delay: 0.7s; }

        .product-card:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(212, 163, 115, 0.15); border-color: var(--pink-soft); }

        .product-card img {width: 100%;height: 500px;object-fit: cover;display: block;}
        
        .product-card {width: 260px;overflow: hidden;border-radius: 12px;box-shadow: 0 4px 20px rgba(0,0,0,0.1);transition: transform 0.3s ease, box-shadow 0.3s ease;position: relative;}

        .product-info { padding: 25px 20px; background: #fff; position: relative; z-index: 2; }
        .product-info h3 { margin: 0 0 10px 0; font-family: 'Georgia', serif; font-size: 1.2em; color: #444; font-weight: normal; }
        .price { color: var(--primary); font-weight: 600; font-size: 1.15em; letter-spacing: 1px; }

        @media (max-width: 768px) {
            header { padding: 15px 20px; }
            .hero h2 { font-size: 2.2em; }
            .product-grid { padding: 20px; }
        }
    </style>
</head>
<body>
    <header>
        <a href="index.php" style="text-decoration: none;">
            <h1><img src="img/image_5.png" alt="AURAQUINA Logo"></h1>
        </a>
        <nav style="display: flex; align-items: center; gap: 20px;">
            <a href="index.php" class="nav-item active">Home</a>
            <a href="store.php" class="nav-item">Store</a>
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
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </a>
            <?php endif; ?>
        </nav>
    </header>

    <div class="hero">
        <h2>Elegance Defined</h2>
        <p>Koleksi eksklusif untuk setiap momen spesialmu.</p>
        <a href="store.php" class="btn-hero">Jelajahi Koleksi</a>
    </div>

    <h2 class="section-title">New Arrivals</h2>

    <div class="product-grid">
<?php
$res = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 8"); 
while($row = mysqli_fetch_assoc($res)) {
?>
    <div class="product-card" onclick="window.location.href='detail.php?id=<?php echo $row['id']; ?>'">

        <img src="img/<?php echo $row['image_url']; ?>" class="active">

        <div class="product-info">
            <h3><?php echo $row['name']; ?></h3>    
            <div class="price">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></div>
        </div>

    </div>
<?php } ?>
</div>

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