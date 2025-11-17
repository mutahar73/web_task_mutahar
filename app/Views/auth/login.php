<?php ob_start(); ?>

<div class="row justify-content-center mt-5">
    <div class="col-md-6 col-lg-5">
        <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5">

            <h3 class="mb-1 text-center">Welcome back</h3>
            <p class="text-muted text-center mb-4">
                Log in to continue to AuthBoard.
            </p>

            <?php if (!empty($error ?? null)): ?>
                <div class="alert alert-danger small">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="/login" method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control rounded-3"
                        placeholder="you@example.com"
                        required
                    >
                </div>

                <div class="mb-2">
                    <label class="form-label fw-semibold">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control rounded-3"
                        placeholder="••••••••"
                        required
                    >
                </div>

                <div class="form-text mb-3">
                    Use the demo account or an email you registered with.
                </div>

                <button type="submit" class="btn btn-primary w-100 rounded-pill mt-2">
                    Log in
                </button>

                <p class="text-center small text-muted mt-3 mb-0">
                    Don't have an account?
                    <a href="/register" class="text-decoration-none">Register</a>
                </p>
            </form>

        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';
?>