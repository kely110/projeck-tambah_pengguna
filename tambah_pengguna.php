<?php
// 1. KONEKSI DATABASE & KONFIGURASI
if (!defined('DB_SERVER')) {
    define('DB_SERVER', 'localhost');
    define('DB_USERNAME', 'root'); 
    define('DB_PASSWORD', '');     
    define('DB_NAME', 'pbl_baru'); 
}
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if (isset($_GET['action']) && $_GET['action'] === 'hapus') {
    $id = $conn->real_escape_string($_GET['id']); // Tambahkan escape string untuk keamanan
    $sql = "UPDATE pengguna SET status_aktif = FALSE WHERE id_user = '$id'";
    echo ($conn->query($sql)) ? "success" : "error";
    exit;
}

$is_ajax_request = isset($_GET['mode']) && $_GET['mode'] === 'partial';
// Bagian awal PHP di tambah_pengguna.php
$search = isset($_GET['search']) ? trim($conn->real_escape_string($_GET['search'])) : '';

// Gunakan kurung ( ) untuk memisahkan logika status dan pencarian
$sql = "SELECT id_user, nama_lengkap, nik, email, peran FROM pengguna WHERE status_aktif = TRUE";

if (!empty($search)) { 
    // Query ini memastikan hanya user aktif DAN yang namanya/NIK-nya cocok yang muncul
    $sql .= " AND (nama_lengkap LIKE '%$search%' OR nik LIKE '%$search%')"; 
}

$sql .= " ORDER BY id_user DESC";
$result = $conn->query($sql);
?>

<?php if (!$is_ajax_request): ?>
<div class="hero-banner-small" style="background: linear-gradient(135deg, #4361ee 0%, #3f37c9 100%); padding: 15px; color: white; text-align: center;">
    <h5 class="mb-0">Manajemen Pengguna</h5>
</div>
<?php endif; ?>

<div class="main-container-compact" style="padding: 15px;">
    <div id="user-content-area" class="compact-card" style="background: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); padding: 15px;">
        
        <div class="row mb-3 align-items-center">
            <div class="col-md-7 d-flex gap-2">
                <button class="btn btn-outline-secondary btn-sm px-3 fw-bold" style="border-radius: 8px;" onclick="window.location.reload();">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </button>
                <button class="btn btn-primary btn-sm px-3 fw-bold" style="border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#addUserModalDalam">
                    <i class="fas fa-plus-circle me-1"></i> Tambah Baru
                </button>
            </div>
            <div class="col-md-5 mt-2 mt-md-0">
                <form id="searchFormUser">
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" id="searchInputUser" placeholder="Cari nama atau NIK..." value="<?php echo htmlspecialchars($search); ?>" style="background: #f1f4f9; border:none; border-radius: 8px 0 0 8px;">
                        <button class="btn btn-primary" type="submit" style="border-radius: 0 8px 8px 0;"><i class="fas fa-search"></i></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle" style="font-size: 0.85rem;">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if ($result && $result->num_rows > 0): 
                        while($row = $result->fetch_assoc()): 
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td class="fw-bold"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                            <td><?php echo htmlspecialchars($row['nik']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><span class="badge rounded-pill bg-info text-dark" style="font-size: 0.7rem;"><?php echo $row['peran']; ?></span></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light text-warning btn-edit-trigger" 
                                        data-id="<?php echo $row['id_user']; ?>" 
                                        data-nama="<?php echo htmlspecialchars($row['nama_lengkap']); ?>"
                                        data-nik="<?php echo htmlspecialchars($row['nik']); ?>"
                                        data-email="<?php echo htmlspecialchars($row['email']); ?>"
                                        data-peran="<?php echo $row['peran']; ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-light text-danger" onclick="hapusUser(<?php echo $row['id_user']; ?>, '<?php echo addslashes($row['nama_lengkap']); ?>')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada data ditemukan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addUserModalDalam" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px;">
            <form id="formTambahUserDalam">
                <input type="hidden" name="id_user" value="">
                <div class="modal-header border-0">
                    <h6 class="fw-bold mb-0">Tambah User Baru</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body py-0">
                    <input type="text" name="nama_lengkap" class="form-control form-control-sm mb-2" placeholder="Nama Lengkap" required>
                    <input type="text" name="nik" class="form-control form-control-sm mb-2" placeholder="NIK" required>
                    <select name="peran" class="form-select form-select-sm mb-2">
                        <option value="Peserta">Peserta</option>
                        <option value="Admin">Admin</option>
                    </select>
                    <input type="email" name="email" class="form-control form-control-sm mb-2" placeholder="Email" required>
                    <input type="password" name="password" class="form-control form-control-sm mb-2" placeholder="Password" required>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary btn-sm w-100">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px;">
            <form id="formEditUser">
                <input type="hidden" name="id_user" id="edit_id_user">
                <div class="modal-header border-0">
                    <h6 class="fw-bold mb-0">Edit Data User</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body py-0">
                    <label class="small fw-bold">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="edit_nama" class="form-control form-control-sm mb-2" required>
                    <label class="small fw-bold">NIK</label>
                    <input type="text" name="nik" id="edit_nik" class="form-control form-control-sm mb-2" required>
                    <label class="small fw-bold">Peran</label>
                    <select name="peran" id="edit_peran" class="form-select form-select-sm mb-2">
                        <option value="Admin">Admin</option>
                        <option value="Peserta">Peserta</option>
                    </select>
                    <label class="small fw-bold">Email</label>
                    <input type="email" name="email" id="edit_email" class="form-control form-control-sm mb-2" required>
                    <label class="small fw-bold">Password (Kosongkan jika tidak ganti)</label>
                    <input type="password" name="password" class="form-control form-control-sm mb-2" placeholder="Isi jika ingin ganti">
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-warning btn-sm w-100 text-white">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // 1. Pencarian
    $('#searchFormUser').on('submit', function(e) {
        e.preventDefault(); // Mencegah reload halaman default
        
        let keyword = $('#searchInputUser').val();
        
        // Memanggil file yang sama dengan parameter search
        // Pastikan 'mainContentArea' adalah ID kontainer utama di index.php Anda
        loadContent('tambah_pengguna.php?mode=partial&search=' + encodeURIComponent(keyword), 'mainContentArea');
    });

    // Opsional: Pencarian otomatis saat mengetik (Real-time)
    $('#searchInputUser').on('keyup', function() {
        let keyword = $(this).val();
        if(keyword.length > 2 || keyword.length == 0) {
            loadContent('tambah_pengguna.php?mode=partial&search=' + encodeURIComponent(keyword), 'mainContentArea');
        }
    });

    // 2. Klik Edit (Isi Modal)
    $(document).on('click', '.btn-edit-trigger', function() {
        $('#edit_id_user').val($(this).data('id'));
        $('#edit_nama').val($(this).data('nama'));
        $('#edit_nik').val($(this).data('nik'));
        $('#edit_email').val($(this).data('email'));
        $('#edit_peran').val($(this).data('peran'));
        $('#editUserModal').modal('show');
    });

    // 3. Simpan Tambah (Refresh Halaman)
    $('#formTambahUserDalam').on('submit', function(e) {
        e.preventDefault();
        $.post('update_pengguna.php', $(this).serialize(), function(res) {
            if(res.trim() === "success") {
                alert("Data berhasil ditambahkan!");
                location.reload(); // Refresh halaman otomatis
            } else {
                alert("Gagal: " + res);
            }
        });
    });

    // 4. Simpan Update (Refresh Halaman)
    $('#formEditUser').on('submit', function(e) {
        e.preventDefault();
        $.post('update_pengguna.php', $(this).serialize(), function(res) {
            if(res.trim() === "success") {
                alert("Data berhasil diupdate!");
                location.reload(); // Refresh halaman otomatis
            } else {
                alert("Gagal update: " + res);
            }
        });
    });
});

// 5. Fungsi Hapus (Refresh Halaman)
function hapusUser(id, nama) {
    if(confirm('Apakah Anda yakin ingin menghapus pengguna "' + nama + '"?')) {
        $.get('tambah_pengguna.php', { action: 'hapus', id: id }, function(res) {
            if(res.trim() === "success") {
                alert("Data berhasil dihapus!");
                location.reload(); // Refresh halaman otomatis
            } else {
                alert("Gagal menghapus data.");
            }
        });
    }
}
</script>