<?php require_once '../app/views/templates/header.php'; ?>

<div class="row justify-content-center mt-4">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="text-center mb-1">Submit Aspirasi</h2>
                <p class="text-center text-muted mb-4">Bantu SMK 5 berkembang dengan memberikan aspirasimu!</p>

                <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($_GET['error']) ?>
                    </div>
                <?php endif; ?>

                <form action="<?= BASE_URL ?>/student/submit" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= $data['csrf_token'] ?>">

                    <div class="mb-3">
                        <label for="nisn" class="form-label">No. NISN</label>
                        <input type="number" id="nisn" name="nisn" class="form-control" required placeholder="e.g. 1234567890">
                    </div>

                    <div class="mb-3">
                        <label for="class" class="form-label">Kelas</label>
                        <input type="text" id="class" name="class" class="form-control" required placeholder="e.g. XII RPL 1">
                    </div>

                    <div class="mb-3">
                        <label for="id_category" class="form-label">Kategori</label>
                        <select id="id_category" name="id_category" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach($data['categories'] as $cat): ?>
                                <option value="<?= $cat['id_category'] ?>"><?= htmlspecialchars($cat['category_description']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">Lokasi</label>
                        <input type="text" id="location" name="location" class="form-control" required placeholder="e.g. Perpustakaan, Ruang TU, dll...">
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea id="description" name="description" class="form-control" rows="5" required placeholder="Masukkan aspirasi mu..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Submit Aspirasi</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../app/views/templates/footer.php'; ?>
