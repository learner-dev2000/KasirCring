<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/koneksi.php';

$query = "SELECT * FROM pegawai ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Daftar Pegawai</h3>
    <a href="/pegawai/tambah_pegawai.php" class="btn btn-primary-custom rounded-pill px-4"><i class="bi bi-plus"></i> Tambah Pegawai</a>
</div>

<div class="card shadow-sm border-0 rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped table-borderless align-middle mb-0">
                <thead class="bg-theme text-white">
                    <tr style="letter-spacing: 0.5px;">
                        <th class="px-4 py-3" style="width: 80px;">ID</th>
                        <th class="py-3">Nama Lengkap</th>
                        <th class="py-3">No. HP</th>
                        <th class="py-3">Jabatan</th>
                        <th class="py-3">Email</th>
                        <th class="px-4 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td class="px-4 text-muted fw-bold">#<?= $row['id'] ?></td>
                        <td class="fw-semibold text-dark"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td><?= htmlspecialchars($row['no_hp']) ?></td>
                        <td><?php
$badge_color = 'bg-secondary'; // Silver untuk Admin
if($row['jabatan'] == 'Manajer') $badge_color = 'bg-warning text-dark'; // Gold
if($row['jabatan'] == 'Kasir') $badge_color = 'bg-danger'; // Bronze (pendekatan)
?>
<span class="badge <?= $badge_color ?> border-0 px-3 py-2"><?= htmlspecialchars($row['jabatan']) ?></span></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td class="px-4 text-end">
                            <a href="/pegawai/edit_pegawai.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-light rounded-pill px-3 me-1"><i class="bi bi-pencil"></i></a>
                            <a href="/pegawai/hapus_pegawai.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Yakin ingin menghapus pegawai ini?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    
                    <?php if(mysqli_num_rows($result) == 0): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-people" style="font-size: 3rem;"></i>
                            <p class="mt-2 mb-0">Tidak ada data pegawai.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
