<?php global $baseUrl; ?>
<div class="auth-container">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card auth-card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <h4 class="fw-bold text-primary">Login</h4>
                            <p class="text-muted small">Masuk untuk melanjutkan pencarian kos Anda</p>
                        </div>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php foreach ($errors as $error): ?>
                                    <?= htmlspecialchars($error); ?>
                                <?php endforeach; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($_SESSION['register_success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                Akun berhasil dibuat! Silakan login.
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            <?php unset($_SESSION['register_success']); ?>
                        <?php endif; ?>

                        <form method="post" action="<?= $baseUrl; ?>?url=auth/login">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" required 
                                       value="<?= htmlspecialchars($email ?? ''); ?>" 
                                       placeholder="contoh@email.com" autofocus>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-semibold">Password</label>
                                <input type="password" name="password" class="form-control" required 
                                       placeholder="Masukkan password">
                            </div>

                            <button type="submit" class="btn btn-primary w-100 fw-semibold rounded-pill py-2">
                                Login
                            </button>
                        </form>

                        <hr class="my-4">

                        <div class="text-center">
                            <span class="text-muted small">Belum punya akun?</span>
                            <a href="<?= $baseUrl; ?>?url=auth/register" class="text-primary fw-semibold small text-decoration-none">Daftar sekarang</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
