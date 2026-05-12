<?php
if (!isLoggedIn()) {
    $_SESSION['error_message'] = "Silakan login terlebih dahulu!";
    header("Location: index.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Ambil data level untuk dropdown
$levels = $db->query("SELECT * FROM level ORDER BY id")->fetchAll();

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $db->prepare("DELETE FROM studies WHERE id = ?");
    if ($stmt->execute([$id])) {
        $_SESSION['success_message'] = "Data pendidikan berhasil dihapus!";
    }
    header("Location: index.php?page=studies");
    exit();
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $idlevel = $_POST['idlevel'];
    $tahun_lulus = $_POST['tahun_lulus'];
    $keterangan = trim($_POST['keterangan']);
    
    if (empty($nama)) {
        $_SESSION['error_message'] = "Nama institusi tidak boleh kosong!";
    } elseif (empty($idlevel)) {
        $_SESSION['error_message'] = "Pilih level pendidikan!";
    } elseif (empty($tahun_lulus)) {
        $_SESSION['error_message'] = "Tahun lulus harus diisi!";
    } else {
        if (isset($_POST['id']) && $_POST['id'] != '') {
            // Update
            $stmt = $db->prepare("UPDATE studies SET nama=?, idlevel=?, tahun_lulus=?, keterangan=? WHERE id=?");
            $stmt->execute([$nama, $idlevel, $tahun_lulus, $keterangan, $_POST['id']]);
            $_SESSION['success_message'] = "Data pendidikan berhasil diupdate!";
        } else {
            // Insert
            $stmt = $db->prepare("INSERT INTO studies (nama, idlevel, tahun_lulus, keterangan) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nama, $idlevel, $tahun_lulus, $keterangan]);
            $_SESSION['success_message'] = "Data pendidikan berhasil ditambahkan!";
        }
    }
    header("Location: index.php?page=studies");
    exit();
}

// Ambil data studies dengan join level
$studies = $db->query("
    SELECT s.*, l.nama as level_nama 
    FROM studies s 
    LEFT JOIN level l ON s.idlevel = l.id 
    ORDER BY s.tahun_lulus DESC
")->fetchAll();
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-graduation-cap"></i> Riwayat Pendidikan</h5>
        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#studyModal" onclick="resetForm()">
            <i class="fas fa-plus"></i> Tambah Pendidikan
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Institusi</th>
                        <th>Level</th>
                        <th>Tahun Lulus</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($studies) > 0): ?>
                        <?php $no = 1; ?>
                        <?php foreach($studies as $study): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= htmlspecialchars($study['nama']) ?></strong></td>
                            <td><span class="badge bg-primary"><?= htmlspecialchars($study['level_nama']) ?></span></td>
                            <td><?= $study['tahun_lulus'] ?></td>
                            <td><?= htmlspecialchars(substr($study['keterangan'] ?? '', 0, 50)) ?></td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick='editStudy(<?= json_encode($study) ?>)'>
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="?page=studies&delete=<?= $study['id'] ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin hapus data ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Belum ada data pendidikan
                                <br>
                                <button class="btn btn-primary btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#studyModal" onclick="resetForm()">
                                    <i class="fas fa-plus"></i> Tambah Sekarang
                                </button>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Form -->
<div class="modal fade" id="studyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-graduation-cap"></i> Form Pendidikan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="studyId">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Institusi <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="studyNama" class="form-control" 
                               placeholder="Contoh: SMK Negeri 1 Jakarta" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Level Pendidikan <span class="text-danger">*</span></label>
                        <select name="idlevel" id="studyLevel" class="form-select" required>
                            <option value="">-- Pilih Level --</option>
                            <?php foreach($levels as $level): ?>
                                <option value="<?= $level['id'] ?>"><?= htmlspecialchars($level['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tahun Lulus <span class="text-danger">*</span></label>
                        <input type="number" name="tahun_lulus" id="studyTahun" class="form-control" 
                               min="1990" max="<?= date('Y') ?>" value="<?= date('Y') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Keterangan / Prestasi</label>
                        <textarea name="keterangan" id="studyKeterangan" class="form-control" rows="3" 
                                  placeholder="Ceritakan pengalaman, prestasi, atau kegiatan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetForm() {
    document.getElementById('studyId').value = '';
    document.getElementById('studyNama').value = '';
    document.getElementById('studyLevel').value = '';
    document.getElementById('studyTahun').value = '<?= date("Y") ?>';
    document.getElementById('studyKeterangan').value = '';
    document.getElementById('submitBtn').innerHTML = 'Simpan';
}

function editStudy(study) {
    document.getElementById('studyId').value = study.id;
    document.getElementById('studyNama').value = study.nama;
    document.getElementById('studyLevel').value = study.idlevel;
    document.getElementById('studyTahun').value = study.tahun_lulus;
    document.getElementById('studyKeterangan').value = study.keterangan || '';
    document.getElementById('submitBtn').innerHTML = 'Update';
    
    var modal = new bootstrap.Modal(document.getElementById('studyModal'));
    modal.show();
}
</script>