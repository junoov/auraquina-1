<?php
session_start();

include 'koneksi.php';

$nama = $_POST['nama'];
$email = $_POST['email'];
$password = $_POST['password'];

// cek email sudah ada
$cek = $conn->query("SELECT * FROM pelanggan WHERE email='$email'");
if ($cek->num_rows > 0) {
    echo "Email sudah terdaftar!";
    exit();
}

// hash password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// insert
$sql = "INSERT INTO pelanggan (nama, email, password) VALUES ('$nama', '$email', '$password_hash')";

if ($conn->query($sql) === TRUE) {
    
    // ambil id terakhir
    $user_id = $conn->insert_id;

    // set session (auto login)
    $_SESSION['pelanggan_id'] = $user_id;
    $_SESSION['pelanggan_nama'] = $nama;
    $_SESSION['pelanggan_email'] = $email;

    // redirect
    header("Location: index.php");
    exit();

} else {
    echo "Gagal register: " . $conn->error;
}

$conn->close();
?>