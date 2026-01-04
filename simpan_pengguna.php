<?php
// process_add_user.php

// 1. Koneksi Database (ulangi konfigurasi)
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); 
define('DB_PASSWORD', '');     
define('DB_NAME', 'pbl_baru'); 

$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die("Koneksi Database Gagal: " . $conn->connect_error);
}

// 2. Cek apakah data dikirim via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil dan bersihkan data input (PENTING untuk keamanan)
    $nama_lengkap = $conn->real_escape_string($_POST['nama_lengkap']);
    $nik          = $conn->real_escape_string($_POST['nik']);
    $email        = $conn->real_escape_string($_POST['email']);
    $peran        = $conn->real_escape_string($_POST['peran']);
    
    // Hash Password sebelum disimpan!
    $password_plain = $_POST['password'];
    $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT); // Gunakan fungsi hash yang aman
    
    // 3. Query INSERT
    $sql = "INSERT INTO pengguna (nama_lengkap, nik, email, password, peran) 
            VALUES ('$nama_lengkap', '$nik', '$email', '$password_hashed', '$peran')";
    
    if ($conn->query($sql) === TRUE) {
        // Jika berhasil, redirect kembali ke halaman utama
        header("Location: tambah_pengguna.php?status=success");
        exit();
    } else {
        // Jika gagal, tampilkan pesan error
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    // Jika diakses tanpa POST, kembalikan ke halaman utama
    header("Location: tambah_pengguna.php");
    exit();
}

$conn->close();
?>