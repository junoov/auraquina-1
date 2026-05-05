<?php
session_start();
$key = $_GET['key'];

// Hapus barang dari memori
if (isset($_SESSION['keranjang'][$key])) {
    unset($_SESSION['keranjang'][$key]);
}

// Deteksi halaman asal secara pintar
$halaman_asal = $_SERVER['HTTP_REFERER'];

// Pastikan parameter cart=open ditambahkan agar laci langsung terbuka lagi
if (strpos($halaman_asal, '?') !== false) {
    // Jika sudah ada parameter (seperti ?id=1), tambahkan pakai &
    $final_url = $halaman_asal . "&cart=open";
} else {
    // Jika belum ada parameter, tambahkan pakai ?
    $final_url = $halaman_asal . "?cart=open";
}

// Bersihkan jika ada double cart=open
$final_url = str_replace("cart=open&cart=open", "cart=open", $final_url);

header("Location: " . $final_url);
exit();
?>