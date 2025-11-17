<?php ob_start(); ?>

<div style="max-width: 720px; margin: 24px auto 0;">
    <div class="app-card">
        <h2 style="font-size:20px; font-weight:600; margin:0 0 12px;">
            Edit post
        </h2>

        <form action="/edit-post" method="POST">
            <input type="hidden" name="id" value="<?= (int)$post['id'] ?>">

            <div class="mb-3">
                <label class="app-form-label">Content</label>
                <textarea
                    name="content"
                    class="form-control app-textarea"
                    rows="4"
                    required
                ><?= htmlspecialchars($post['content'] ?? '') ?></textarea>
            </div>

            <div style="display:flex; flex-wrap:wrap; gap:8px; align-items:center;">
                <button type="submit" class="app-btn-primary" style="width:auto; padding-inline:18px;">
                    Save changes
                </button>
                <a href="/posts"
                   style="
                        font-size:13px;
                        padding:8px 16px;
                        border-radius:999px;
                        border:1px solid rgba(148,163,184,0.6);
                        text-decoration:none;
                        color:#e5e7eb;
                   ">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';
?>