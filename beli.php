<?php
session_start();
$id_produk = $_POST['id'];
$warna = $_POST['warna'];
$ukuran = $_POST['ukuran'];

// Menggabungkan ID, Warna, Ukuran jadi satu kunci memori
$cart_key = $id_produk . '-' . $warna . '-' . $ukuran;

if (isset($_SESSION['keranjang'][$cart_key])) {
    $_SESSION['keranjang'][$cart_key] += 1;
} else {
    $_SESSION['keranjang'][$cart_key] = 1;
}

// Langsung kembali ke detail tanpa alert, dan otomatis buka slide-out cart
header("Location: detail.php?id=$id_produk&cart=open");
exit();
?>