<?php require_once '../app/views/templates/header.php'; ?>

<div class="row justify-content-center mt-4">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h2 class="mb-1">Cek Laporan Aspirasimu</h2>
                <p class="text-muted mb-4">Masukkan NISN untuk melihat status laporan.</p>

                <form action="<?= BASE_URL ?>/student/track" method="GET" class="d-flex gap-2">
                    <input type="number" name="nisn" class="form-control" placeholder="Masukkan NISN mu..." value="<?= isset($data['nisn']) ? $data['nisn'] : '' ?>" required>
                    <button type="submit" class="btn btn-primary px-4">Cek</button>
                </form>
            </div>
        </div>

        <?php if(isset($data['nisn'])): ?>
            <h3 class="h4 mb-3">Hasil untuk NISN: <?= $data['nisn'] ?></h3>
            
            <?php if(empty($data['aspirasi'])): ?>
                <div class="alert alert-info text-center">Tidak ada data yang ditemukan untuk NISN ini.</div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach($data['aspirasi'] as $asp): ?>
                        <div class="card shadow-sm">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-bold text-primary">ID: #<?= $asp['id_report'] ?></span>
                                    <?php 
                                        $badgeClass = 'bg-warning text-dark';
                                        if($asp['status'] == 'Proses') $badgeClass = 'bg-info text-dark';
                                        if($asp['status'] == 'Selesai') $badgeClass = 'bg-success';
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= $asp['status'] ?></span>
                                </div>
                                
                                <div class="mb-1">
                                    <strong class="text-muted">Kategori:</strong> <?= htmlspecialchars($asp['category_description']) ?>
                                </div>
                                <div class="mb-3">
                                    <strong class="text-muted">Lokasi:</strong> <?= htmlspecialchars($asp['location']) ?>
                                </div>
                                
                                <p class="p-3 bg-light rounded border-start border-primary border-4 mb-3">
                                    <?= nl2br(htmlspecialchars($asp['description'])) ?>
                                </p>
                                
                                <?php if(!empty($asp['feedback'])): ?>
                                    <div class="p-3 bg-info bg-opacity-10 rounded border-start border-info border-4 mb-3">
                                        <strong class="text-info d-block mb-2">Respons Admin:</strong>
                                        <?= nl2br(htmlspecialchars($asp['feedback'])) ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="small text-muted mt-3">
                                    Disubmit pada: <?= date('d M Y, H:i', strtotime($asp['created_at'])) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../app/views/templates/footer.php'; ?>
