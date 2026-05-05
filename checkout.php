<?php
session_start();
include 'koneksi.php';

// Pastikan keranjang tidak kosong
if (empty($_SESSION['keranjang'])) {
    echo "<script>alert('Keranjang kosong!'); location='index.php';</script>";
    exit();
}

// 1. GANTI DENGAN NOMOR WA KAMU (Wajib pakai awalan 62, jangan 0)
$no_wa = "6281288395949"; 

// 2. Format salam pembuka
$pesan = "Halo Admin Auraquina, saya ingin memesan dress berikut:\n\n";
$total_belanja = 0;

// 3. Looping untuk mengambil daftar belanjaan beserta Varian (Warna & Ukuran)
foreach ($_SESSION['keranjang'] as $cart_key => $jumlah) {
    // Memecah kode unik keranjang untuk mendapatkan ID Baju, Warna, dan Ukuran
    list($id_p, $warna, $ukuran) = explode('-', $cart_key);
    
    $sql = "SELECT * FROM products WHERE id = '$id_p'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    $subtotal = $row['price'] * $jumlah;
    $total_belanja += $subtotal;

    // Menyusun baris pesanan agar rapi di WA
    $pesan .= "👗 *" . $row['name'] . "*\n";
    $pesan .= "   Detail: Warna " . $warna . ", Size " . $ukuran . "\n";
    $pesan .= "   Jumlah: " . $jumlah . " pcs\n";
    $pesan .= "   Subtotal: Rp " . number_format($subtotal, 0, ',', '.') . "\n\n";
}

// 4. Tambahkan total harga di paling bawah
$pesan .= "➖➖➖➖➖➖➖➖➖➖\n";
$pesan .= "💰 *Total Belanja: Rp " . number_format($total_belanja, 0, ',', '.') . "*\n";
$pesan .= "➖➖➖➖➖➖➖➖➖➖\n\n";
$pesan .= "Mohon info untuk total tagihan beserta ongkos kirimnya ya. Terima kasih!";

// 5. Ubah teks pesan agar aman dibaca oleh link WhatsApp
$pesan_url = urlencode($pesan);

// 6. Kosongkan keranjang karena pesanan sudah diteruskan ke WA
unset($_SESSION['keranjang']);

// 7. Lempar pembeli ke aplikasi WhatsApp
header("Location: https://wa.me/$no_wa?text=$pesan_url");
exit();
?>