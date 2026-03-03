<?php global $baseUrl; ?>
<div class="auth-container">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card auth-card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <h4 class="fw-bold text-primary">Daftar Akun</h4>
                            <p class="text-muted small">Buat akun untuk mulai mencari kos impian Anda</p>
                        </div>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Oops!</strong>
                                <ul class="mb-0 mt-2">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?= htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="<?= $baseUrl; ?>?url=auth/register">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" required 
                                       value="<?= htmlspecialchars($old['name'] ?? ''); ?>" 
                                       placeholder="Masukkan nama lengkap">
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" required 
                                       value="<?= htmlspecialchars($old['email'] ?? ''); ?>" 
                                       placeholder="contoh@email.com">
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nomor HP (Opsional)</label>
                                <input type="tel" name="phone" class="form-control" 
                                       value="<?= htmlspecialchars($old['phone'] ?? ''); ?>" 
                                       placeholder="08xxxxxxxxxx">
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Password</label>
                                <input type="password" name="password" class="form-control" required 
                                       placeholder="Minimal 6 karakter">
                                <div class="form-text small">Minimal 6 karakter</div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-semibold">Konfirmasi Password</label>
                                <input type="password" name="confirm_password" class="form-control" required 
                                       placeholder="Ulangi password">
                            </div>

                            <button type="submit" class="btn btn-primary w-100 fw-semibold rounded-pill py-2">
                                Daftar Sekarang
                            </button>
                        </form>

                        <hr class="my-4">

                        <div class="text-center">
                            <span class="text-muted small">Sudah punya akun?</span>
                            <a href="<?= $baseUrl; ?>?url=auth/login" class="text-primary fw-semibold small text-decoration-none">Login di sini</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
