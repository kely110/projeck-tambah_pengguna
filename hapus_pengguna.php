<?php
session_start(); 

// 1. Koneksi Database ke tabel pengguna
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'pbl_baru';
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 2. Proses Penghapusan
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_user = $_GET['id'];

    // Validasi: Jangan biarkan admin menghapus dirinya sendiri
    if (isset($_SESSION['id_user']) && $id_user == $_SESSION['id_user']) {
        echo "self_delete_error";
        exit;
    }

    // Eksekusi penghapusan pada tabel 'pengguna'
    $stmt = $conn->prepare("DELETE FROM pengguna WHERE id_user = ?");
    $stmt->bind_param("i", $id_user);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "success"; // Respon untuk AJAX
        } else {
            echo "not_found";
        }
    } else {
        echo "query_error";
    }
    $stmt->close();
}
$conn->close();
?>