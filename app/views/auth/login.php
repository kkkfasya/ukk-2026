<?php require_once '../app/views/templates/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4 mt-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="text-center mb-1">Admin Login</h2>
                
                <?php if(!empty($data['error'])): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($data['error']) ?>
                    </div>
                <?php endif; ?>

                <form action="<?= BASE_URL ?>/auth/login" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= $data['csrf_token'] ?>">
                    
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" id="username" name="username" class="form-control" required autocomplete="username">
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required autocomplete="current-password">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Sign In</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../app/views/templates/footer.php'; ?>
