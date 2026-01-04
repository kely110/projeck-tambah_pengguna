<?php
// update_pengguna.php
// Skrip ini sekarang menangani proses INSERT (Tambah) dan UPDATE (Edit)

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); 
define('DB_PASSWORD', '');     
define('DB_NAME', 'pbl_baru'); 

$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die("Koneksi Database Gagal: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil data (id_user akan kosong jika dari form Tambah Baru)
    $id_user      = isset($_POST['id_user']) ? $_POST['id_user'] : ''; 
    $nama_lengkap = $_POST['nama_lengkap'];
    $nik          = $_POST['nik'];
    $email        = $_POST['email'];
    $peran        = $_POST['peran'];
    $password_plain = $_POST['password']; 
    
    if (empty($id_user)) {
        // --- LOGIKA TAMBAH (INSERT) ---
        $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);
        $sql = "INSERT INTO pengguna (nama_lengkap, nik, email, peran, password, status_aktif) VALUES (?, ?, ?, ?, ?, TRUE)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $nama_lengkap, $nik, $email, $peran, $password_hashed);
    } else {
        // --- LOGIKA UPDATE (Struktur Asli Tetap Dipertahankan) ---
        $params = [$nama_lengkap, $nik, $email, $peran];
        $types = "ssss";
        $set_clauses = "nama_lengkap = ?, nik = ?, email = ?, peran = ?";
        
        if (!empty($password_plain)) {
            $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);
            $set_clauses .= ", password = ?";
            $types .= "s";
            $params[] = $password_hashed;
        }

        $types .= "i";
        $params[] = $id_user; 
        
        $sql = "UPDATE pengguna SET $set_clauses WHERE id_user = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params); 
    }

    // Eksekusi dan respon untuk AJAX
    if ($stmt->execute()) {
        echo "success"; 
    } else {
        echo "error: " . $stmt->error;
    }

    $stmt->close();
    
} else {
    header("Location: tambah_pengguna.php");
    exit();
}

$conn->close();
?>