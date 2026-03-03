<?php global $baseUrl; ?>
<div class="container py-5" style="max-width:420px;">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h5 class="mb-1 text-center">Login Admin</h5>
            <p class="small text-muted text-center mb-4">Masuk untuk mengelola data kos & kontrakan.</p>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger py-2 small mb-3"><?= htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label small">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100 rounded-pill fw-semibold">Masuk</button>
            </form>
        </div>
    </div>
</div>
