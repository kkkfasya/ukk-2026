<?php require_once '../app/views/templates/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4 mt-2">
    <h2 class="mb-0">Admin Dashboard</h2>
    <span class="text-muted">Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?></span>
</div>

<?php if(isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($_GET['success']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm mb-4">
    <div class="card-body p-4">
        <form action="<?= BASE_URL ?>/admin/index" method="GET" class="row g-3 align-items-center">
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" <?= (isset($_GET['status']) && $_GET['status'] == 'Menunggu') ? 'selected' : '' ?>>Menunggu</option>
                    <option value="Proses" <?= (isset($_GET['status']) && $_GET['status'] == 'Proses') ? 'selected' : '' ?>>Proses</option>
                    <option value="Selesai" <?= (isset($_GET['status']) && $_GET['status'] == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                </select>
            </div>
            <div class="col-md-6">
                <input type="text" name="keyword" class="form-control" placeholder="Cari aspirasi..." value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="<?= BASE_URL ?>/admin/index" class="btn btn-outline-secondary w-100">Bersihkan</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="py-3">NISN/Kelas</th>
                    <th class="py-3">Kategori</th>
                    <th class="py-3">Status</th>
                    <th class="py-3">Tanggal</th>
                    <th class="px-4 py-3 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($data['aspirasi'])): ?>
                    <tr>
                        <td colspan="6" class="text-center p-5 text-muted">Tidak ada aspirasi yang ditemukan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($data['aspirasi'] as $asp): ?>
                        <tr>
                            <td class="px-4 fw-bold">#<?= $asp['id_report'] ?></td>
                            <td>
                                <div><?= htmlspecialchars($asp['nisn']) ?></div>
                                <div class="small text-muted"><?= htmlspecialchars($asp['class']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($asp['category_description']) ?></td>
                            <td>
                                <?php 
                                    $badgeClass = 'bg-warning text-dark';
                                    if($asp['status'] == 'Proses') $badgeClass = 'bg-info text-dark';
                                    if($asp['status'] == 'Selesai') $badgeClass = 'bg-success';
                                ?>
                                <span class="badge <?= $badgeClass ?>"><?= $asp['status'] ?></span>
                            </td>
                            <td class="small"><?= date('d M Y', strtotime($asp['created_at'])) ?></td>
                            <td class="px-4 text-end">
                                <a href="<?= BASE_URL ?>/admin/detail/<?= $asp['id_report'] ?>" class="btn btn-sm btn-primary px-3">Lihat</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../app/views/templates/footer.php'; ?>
