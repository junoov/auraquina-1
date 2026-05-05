<?php
session_start();
$key = $_GET['key'];
$aksi = $_GET['aksi'];

if (isset($_SESSION['keranjang'][$key])) {
    if ($aksi == 'tambah') { 
        $_SESSION['keranjang'][$key] += 1; 
    } elseif ($aksi == 'kurang') { 
        $_SESSION['keranjang'][$key] -= 1; 
    }
    
    $new_qty = $_SESSION['keranjang'][$key];
    if ($new_qty <= 0) unset($_SESSION['keranjang'][$key]);

    // Hitung total barang di seluruh keranjang untuk update badge
    $total_items = array_sum($_SESSION['keranjang']);

    // Kirim data lengkap ke JavaScript
    echo json_encode([
        "status" => "success",
        "new_qty" => $new_qty,
        "total_items" => $total_items
    ]);
}
?>