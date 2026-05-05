<?php
session_start();
include 'koneksi.php';

if (empty($_SESSION['keranjang'])) {
    echo "<script>alert('Keranjang kosong!'); location='index.php';</script>";
    exit();
}

// Menangkap data dari form checkout_form.php
$nama = $_POST['nama'];
$nohp = $_POST['nohp'];
$email = $_POST['email'];
$alamat = $_POST['alamat'];

// 1. GANTI DENGAN NOMOR WA KAMU (Awalan 62)
$no_wa = "6281234567890"; 

// 2. Format salam pembuka
$pesan = "Halo Admin Auraquina, saya ingin memesan produk berikut:\n\n";
$total_belanja = 0;

// 3. Looping keranjang belanja
foreach ($_SESSION['keranjang'] as $cart_key => $jumlah) {
    list($id_p, $warna, $ukuran) = explode('-', $cart_key);
    $sql = "SELECT * FROM products WHERE id = '$id_p'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    $subtotal = $row['price'] * $jumlah;
    $total_belanja += $subtotal;

    $pesan .= "👗 *" . $row['name'] . "*\n";
    $pesan .= "   Detail: Warna " . $warna . ", Size " . $ukuran . "\n";
    $pesan .= "   Jumlah: " . $jumlah . " pcs\n";
    $pesan .= "   Subtotal: Rp " . number_format($subtotal, 0, ',', '.') . "\n\n";
}

$pesan .= "➖➖➖➖➖➖➖➖➖➖\n";
$pesan .= "💰 *Total Belanja: Rp " . number_format($total_belanja, 0, ',', '.') . "*\n";
$pesan .= "➖➖➖➖➖➖➖➖➖➖\n\n";

// 4. Tambahkan Data Pengiriman Pembeli ke WA
$pesan .= "📍 *DATA PENGIRIMAN:*\n";
$pesan .= "Nama: " . $nama . "\n";
$pesan .= "No HP: " . $nohp . "\n";
$pesan .= "Email: " . $email . "\n";
$pesan .= "Alamat:\n" . $alamat . "\n\n";

$pesan .= "Mohon segera diproses ya. Terima kasih!";

// 5. SIMPAN KE DATABASE (Jika pelanggan sudah login)
if (isset($_SESSION['pelanggan_id'])) {
    $id_cust = $_SESSION['pelanggan_id'];
    // Simpan ringkasan produk ke satu kolom text
    $detail_db = mysqli_real_escape_string($conn, $pesan); 
    
    $query_simpan = "INSERT INTO orders (customer_id, nama_penerima, total_bayar, detail_produk) 
                     VALUES ('$id_cust', '$nama', '$total_belanja', '$detail_db')";
    mysqli_query($conn, $query_simpan);
}

// 6. Kosongkan keranjang & Arahkan ke WA
$pesan_url = urlencode($pesan);
unset($_SESSION['keranjang']);
header("Location: https://wa.me/$no_wa?text=$pesan_url");
exit();
?>