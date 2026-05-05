<?php
// Pastikan koneksi tersedia karena file ini di-include
include 'koneksi.php';
?>

<style>
    /* --- ANIMASI & LAYOUT --- */
    .cart-overlay { 
        display: none; 
        position: fixed; 
        top: 0; left: 0; 
        width: 100%; height: 100%; 
        background: rgba(0,0,0,0.4); 
        z-index: 999; 
        backdrop-filter: blur(3px); /* Efek blur estetik */
    }
    .cart-overlay.open { display: block; }

    .cart-drawer { 
        position: fixed; 
        top: 0; right: -400px; /* Sembunyi di kanan */
        width: 350px; 
        height: 100vh; 
        background: #fff; 
        z-index: 1000; 
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); 
        display: flex; 
        flex-direction: column; 
        box-shadow: -5px 0 15px rgba(0,0,0,0.1); 
    }
    .cart-drawer.open { right: 0; }

    /* Header Laci */
    .cart-header { 
        padding: 25px; 
        border-bottom: 1px solid #eee; 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
    }
    .cart-header h3 { margin: 0; font-family: 'Georgia', serif; color: #d4a373; }
    .close-cart { font-size: 28px; cursor: pointer; color: #aaa; transition: 0.3s; }
    .close-cart:hover { color: #333; transform: rotate(90deg); }

    /* Isi Keranjang */
    .cart-body { padding: 20px; flex-grow: 1; overflow-y: auto; }
    .cart-item { 
        display: flex; 
        flex-direction: column; 
        border-bottom: 1px solid #f9f9f9; 
        padding-bottom: 15px; 
        margin-bottom: 15px; 
        animation: fadeIn 0.5s ease;
    }
    @keyframes fadeIn { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: translateX(0); } }

    .cart-item h4 { margin: 0 0 5px 0; font-size: 1em; color: #333; }
    .cart-item p { margin: 2px 0; font-size: 0.85em; color: #888; }
    
    /* Kontrol Jumlah */
    .qty-control { display: flex; align-items: center; margin-top: 10px; gap: 10px; }
    .btn-qty { 
        border: none; background: #f0f0f0; 
        width: 30px; height: 30px; 
        border-radius: 5px; cursor: pointer; 
        font-weight: bold; transition: 0.2s; 
    }
    .btn-qty:hover { background: #d4a373; color: white; }
    .qty-angka { font-weight: bold; min-width: 20px; text-align: center; }

    .btn-hapus-item { 
        color: #ff4d4d; 
        text-decoration: none; 
        font-size: 0.8em; 
        margin-left: auto; 
        font-weight: bold;
    }

    /* Footer Laci */
    .cart-footer { padding: 25px; border-top: 1px solid #eee; background: #fff9f9; }
    .total-price { display: flex; justify-content: space-between; margin-bottom: 20px; font-weight: bold; font-size: 1.1em; }
    .btn-checkout { 
        display: block; 
        text-align: center; 
        background: #333; 
        color: white; 
        padding: 15px; 
        text-decoration: none; 
        border-radius: 8px; 
        font-weight: bold; 
        transition: 0.3s; 
    }
    .btn-checkout:hover { background: #d4a373; transform: translateY(-2px); }
</style>

<div class="cart-overlay" id="cartOverlay" onclick="closeCart()"></div>

<div class="cart-drawer" id="cartDrawer">
    <div class="cart-header">
        <h3>Keranjang Belanja</h3>
        <span class="close-cart" onclick="closeCart()">&times;</span>
    </div>

    <div class="cart-body">
        <?php
        $total_belanja = 0;
        if (!empty($_SESSION['keranjang'])) {
            foreach ($_SESSION['keranjang'] as $cart_key => $jumlah) {
                // Memecah ID-Warna-Ukuran
                $data = explode('-', $cart_key);
                $id_p = $data[0];
                $warna = $data[1];
                $ukuran = $data[2];

                $q = mysqli_query($conn, "SELECT * FROM products WHERE id='$id_p'");
                $row = mysqli_fetch_assoc($q);
                $subtotal = $row['price'] * $jumlah;
                $total_belanja += $subtotal;
        ?>
                <div class="cart-item">
                    <h4><?php echo $row['name']; ?></h4>
                    <p>Varian: <?php echo $warna; ?> | Size: <?php echo $ukuran; ?></p>
                    <p style="color: #d4a373; font-weight: bold;">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></p>
                    
                    <div class="qty-control">
                        <button onclick="updateQtyAjax('<?php echo $cart_key; ?>', 'kurang')" class="btn-qty">-</button>
                        <span class="qty-angka"><?php echo $jumlah; ?></span>
                        <button onclick="updateQtyAjax('<?php echo $cart_key; ?>', 'tambah')" class="btn-qty">+</button>
                        
                        <a href="hapus_keranjang.php?key=<?php echo $cart_key; ?>" class="btn-hapus-item">Hapus</a>
                    </div>
                </div>
        <?php 
            }
        } else {
            echo "<div style='text-align:center; margin-top:50px; color:#ccc;'>
                    <svg width='50' height='50' fill='none' stroke='currentColor' stroke-width='1' viewBox='0 0 24 24'><path d='M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z'></path></svg>
                    <p>Wah, keranjangmu masih kosong!</p>
                  </div>";
        }
        ?>
    </div>

    <div class="cart-footer">
        <div class="total-price">
            <span>Total Bayar:</span>
            <span style="color: #d4a373;">Rp <?php echo number_format($total_belanja, 0, ',', '.'); ?></span>
        </div>
        <?php if (!empty($_SESSION['keranjang'])): ?>
            <a href="checkout_option.php" class="btn-checkout">Lanjut Checkout</a>
        <?php endif; ?>
    </div>
</div>

<script>
    // Fungsi buka laci
    function openCart() {
        document.getElementById('cartDrawer').classList.add('open');
        document.getElementById('cartOverlay').classList.add('open');
    }

    // Fungsi tutup laci
    function closeCart() {
        document.getElementById('cartDrawer').classList.remove('open');
        document.getElementById('cartOverlay').classList.remove('open');
    }

    // Fungsi update angka tanpa kedip (AJAX)
    function updateQtyAjax(key, aksi) {
    fetch('ubah_keranjang.php?key=' + key + '&aksi=' + aksi)
        .then(response => response.json())
        .then(data => {
            if (data.status === "success") {
                if (data.new_qty <= 0) {
                    location.reload(); 
                } else {
                    // 1. Ambil konten terbaru dari server untuk memperbarui isi laci
                    fetch(window.location.href)
                        .then(res => res.text())
                        .then(html => {
                            let parser = new DOMParser();
                            let doc = parser.parseFromString(html, 'text/html');
                            
                            // Update isi body laci keranjang dan footer (total harga)
                            document.querySelector('.cart-body').innerHTML = doc.querySelector('.cart-body').innerHTML;
                            document.querySelector('.cart-footer').innerHTML = doc.querySelector('.cart-footer').innerHTML;
                            
                            // 2. UPDATE SEMUA BADGE DI HALAMAN (Termasuk yang di Header Beranda)
                            // Kita cari semua elemen span/div yang menampilkan angka keranjang
                            const allBadges = document.querySelectorAll('.cart-badge, nav a span, header nav span');
                            allBadges.forEach(badge => {
                                badge.innerText = data.total_items;
                            });
                        });
                }
            }
        });
}
    // PENTING: Menangani pembukaan laci otomatis setelah klik "Beli"
    window.addEventListener('load', () => {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('cart') === 'open') {
            openCart();
            
            // Bersihkan parameter ?cart=open dari URL agar rapi (tapi tetap simpan ID produk jika ada)
            let cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
            if (urlParams.has('id')) {
                cleanUrl += "?id=" + urlParams.get('id');
            }
            window.history.replaceState({}, document.title, cleanUrl);
        }
    });
</script>