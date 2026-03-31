<?php require_once '../app/views/templates/header.php'; ?>

<div class="mb-4 mt-2">
    <a href="<?= BASE_URL ?>/admin/index" class="text-decoration-none">&larr; Kembali ke Dashboard</a>
</div>

<?php if(isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($_GET['success']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-body p-4">
                <h3 class="card-title h4 mb-4">Detail Aspirasi #<?= $data['aspiration']['id_report'] ?></h3>
                
                <table class="table table-borderless mb-4">
                    <tr>
                        <th class="text-muted w-25 ps-0">NISN Siswa</th>
                        <td><strong><?= htmlspecialchars($data['aspiration']['nisn']) ?></strong> (<?= htmlspecialchars($data['aspiration']['class']) ?>)</td>
                    </tr>
                    <tr>
                        <th class="text-muted ps-0">Kategori</th>
                        <td><?= htmlspecialchars($data['aspiration']['category_description']) ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted ps-0">Lokasi</th>
                        <td><?= htmlspecialchars($data['aspiration']['location']) ?></td>
                    </tr>
                    <tr>
                        <th class="text-muted ps-0">Tanggal</th>
                        <td><?= date('d F Y, H:i', strtotime($data['aspiration']['created_at'])) ?></td>
                    </tr>
                </table>
                
                <h6 class="text-muted mb-2">Deskripsi:</h6>
                <p class="p-4 bg-light rounded border-start border-primary border-4 mb-0">
                    <?= nl2br(htmlspecialchars($data['aspiration']['description'])) ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Update Section -->
    <div class="col-lg-5">
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h3 class="card-title h5 mb-3">Perbarui Status & Respons</h3>
                <form action="<?= BASE_URL ?>/admin/updateStatus/<?= $data['aspiration']['id_report'] ?>" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= $data['csrf_token'] ?>">
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="Menunggu" <?= $data['aspiration']['status'] == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                            <option value="Proses" <?= $data['aspiration']['status'] == 'Proses' ? 'selected' : '' ?>>Proses</option>
                            <option value="Selesai" <?= $data['aspiration']['status'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="feedback" class="form-label">Respons Admin</label>
                        <textarea id="feedback" name="feedback" class="form-control" rows="5" placeholder="Beri respons pada siswa..."><?= htmlspecialchars($data['aspiration']['feedback'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Simpan Update</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-danger">
            <div class="card-body p-4">
                <p class="text-muted small mb-3">Penghapusan bersifat permanen.</p>
                <form action="<?= BASE_URL ?>/admin/delete/<?= $data['aspiration']['id_report'] ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this aspiration?');">
                    <input type="hidden" name="csrf_token" value="<?= $data['csrf_token'] ?>">
                    <button type="submit" class="btn btn-danger w-100">Hapus Aspirasi</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../app/views/templates/footer.php'; ?>
