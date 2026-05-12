<?php
if (!isLoggedIn()) {
    $_SESSION['error_message'] = "Silakan login terlebih dahulu!";
    header("Location: index.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $db->prepare("DELETE FROM level WHERE id = ?");
    if ($stmt->execute([$id])) {
        $_SESSION['success_message'] = "Data level berhasil dihapus!";
    }
    header("Location: index.php?page=level");
    exit();
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    
    if (empty($nama)) {
        $_SESSION['error_message'] = "Nama level tidak boleh kosong!";
    } else {
        if (isset($_POST['id']) && $_POST['id'] != '') {
            // Update
            $stmt = $db->prepare("UPDATE level SET nama = ? WHERE id = ?");
            $stmt->execute([$nama, $_POST['id']]);
            $_SESSION['success_message'] = "Data level berhasil diupdate!";
        } else {
            // Insert
            $stmt = $db->prepare("INSERT INTO level (nama) VALUES (?)");
            $stmt->execute([$nama]);
            $_SESSION['success_message'] = "Data level berhasil ditambahkan!";
        }
    }
    header("Location: index.php?page=level");
    exit();
}

$levels = $db->query("SELECT * FROM level ORDER BY id")->fetchAll();
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-layer-group"></i> Manajemen Level Pendidikan</h5>
    </div>
    <div class="card-body">
        <!-- Form Tambah Level -->
        <form method="POST" class="mb-4">
            <input type="hidden" name="id" id="editId">
            <div class="row g-2">
                <div class="col-md-8">
                    <input type="text" name="nama" id="namaLevel" class="form-control" 
                           placeholder="Contoh: TK, SD, SMP, SMA, SMK, D3, S1, S2, S3" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100" id="submitBtn">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </div>
        </form>
        
        <!-- Tabel Data -->
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Level</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($levels) > 0): ?>
                        <?php foreach($levels as $level): ?>
                        <tr>
                            <td><?= $level['id'] ?></td>
                            <td><?= htmlspecialchars($level['nama']) ?></td>
                            <td>
                                <button class="btn btn-sm btn-warning" 
                                        onclick="editLevel(<?= $level['id'] ?>, '<?= htmlspecialchars($level['nama']) ?>')">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <a href="?page=level&delete=<?= $level['id'] ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin hapus level ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                             </div>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center">Belum ada data</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function editLevel(id, nama) {
    document.getElementById('editId').value = id;
    document.getElementById('namaLevel').value = nama;
    document.getElementById('submitBtn').innerHTML = '<i class="fas fa-edit"></i> Update';
}

// Reset form saat halaman dimuat
window.onload = function() {
    document.getElementById('editId').value = '';
    document.getElementById('namaLevel').value = '';
    document.getElementById('submitBtn').innerHTML = '<i class="fas fa-save"></i> Simpan';
}
</script>