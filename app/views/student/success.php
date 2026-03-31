<?php require_once '../app/views/templates/header.php'; ?>

<div class="row justify-content-center mt-5">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm text-center">
            <div class="card-body p-5">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" class="text-success mb-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><path d="m9 11 3 3L22 4"></path></svg>
                
                <h2 class="mb-2">Masukan Berhasil!</h2>
                <p class="text-muted mb-4">Aspirasi mu telah diterima.</p>
                
                <?php if(!empty($data['id'])): ?>
                    <div class="mb-4">
                        <p class="mb-1">ID Laporan:</p>
                        <strong class="text-primary fs-3">#<?= htmlspecialchars($data['id']) ?></strong>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-center gap-3">
                    <a href="<?= BASE_URL ?>" class="btn btn-outline-primary">Masuskan Aspirasi Lain</a>
                    <a href="<?= BASE_URL ?>/student/track" class="btn btn-primary">Cek Status</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../app/views/templates/footer.php'; ?>
