<?php
session_start();
// Hapus semua data login dari memori browser
session_destroy();
echo "<script>alert('Anda telah keluar.'); location='index.php';</script>";
?>