<?php ob_start(); ?>

<div style="max-width: 420px; margin: 60px auto; padding: 32px; background: rgba(255,255,255,0.55);
            backdrop-filter: blur(18px); border-radius: 16px; box-shadow: 0 4px 28px rgba(0,0,0,0.08);">

    <h2 style="text-align:center; margin-bottom: 6px; font-weight:700; color:#111;">Create an Account</h2>
    <p style="text-align:center; margin-bottom: 28px; color:#444; font-size:14px;">
        Join AuthBoard and get started instantly!
    </p>

    <?php if (!empty($_SESSION['error'])): ?>
        <div style="background:#ffe5e5; padding:10px 14px; border-left:4px solid #ff4b4b;
                    margin-bottom:15px; border-radius:6px; color:#b60000;">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/register">
        
        <label style="font-weight:600; margin-bottom:6px; display:block;">Full Name</label>
        <input type="text" name="name" required
               style="width:100%; padding:10px 12px; border:1px solid #ccc; border-radius:8px;
                      margin-bottom:16px;">

        <label style="font-weight:600; margin-bottom:6px; display:block;">Email</label>
        <input type="email" name="email" required
               style="width:100%; padding:10px 12px; border:1px solid #ccc; border-radius:8px;
                      margin-bottom:16px;">

        <label style="font-weight:600; margin-bottom:6px; display:block;">Password</label>
        <input type="password" name="password" required
               style="width:100%; padding:10px 12px; border:1px solid #ccc; border-radius:8px;
                      margin-bottom:20px;">

        <button type="submit"
                style="width:100%; padding:12px 0; background:#2563eb; color:white;
                       border:none; border-radius:8px; font-weight:600; cursor:pointer;">
            Create Account
        </button>
    </form>

    <p style="text-align:center; margin-top:18px; font-size:14px; color:#555;">
        Already have an account? <a href="/login" style="color:#2563eb; text-decoration:none;">Log in</a>
    </p>
</div>

<?php $content = ob_get_clean(); include __DIR__ . '/../layout.php'; ?>