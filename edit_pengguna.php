<?php
// edit_pengguna.php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); 
define('DB_PASSWORD', '');     
define('DB_NAME', 'pbl_baru'); 

$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die("error: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Mengambil data dari form modal edit
    $id = $_POST['id_user'];
    $nama = $conn->real_escape_string($_POST['nama_lengkap']);
    $nik = $conn->real_escape_string($_POST['nik']);
    $peran = $conn->real_escape_string($_POST['peran']);
    $email = $conn->real_escape_string($_POST['email']);
    
    // Update data pengguna di database
    $sql = "UPDATE pengguna SET 
            nama_lengkap = '$nama', 
            nik = '$nik', 
            peran = '$peran', 
            email = '$email' 
            WHERE id_user = $id";

    if ($conn->query($sql)) {
        echo "success"; // Respon untuk AJAX
    } else {
        echo "error: " . $conn->error;
    }
}
$conn->close();
?>