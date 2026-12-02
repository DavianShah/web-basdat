<?php
/** Halaman masuk — berdiri sendiri, tanpa shell aplikasi. */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — IPB Robotic Club</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Spline+Sans+Mono:wght@400;500&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<main class="auth-shell">
    <div class="auth-brand">
        <span class="brand-mark"><img src="/assets/logo.png" alt="Logo IPB Robotic Club"></span>
        <div>
            <h1>IPB Robotic Club</h1>
            <p>Masuk ke sistem manajemen klub</p>
        </div>
    </div>

    <section class="card auth-card" aria-label="Form masuk">
        <?php if (!empty($error)): ?>
            <div class="flash flash-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post" action="/login">
            <?= $csrfField ?>
            <label>
                <span>Email</span>
                <input type="email" name="email" required autocomplete="username" placeholder="admin@robotic.club">
            </label>
            <label>
                <span>Kata sandi</span>
                <input type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
            </label>
            <button class="btn btn-primary" type="submit">Masuk</button>
        </form>
    </section>

    <p class="muted" style="text-align:center;max-width:400px;font-size:13px;">
        Demo: admin@robotic.club / admin123 · pemimpin@robotic.club / pemimpin123
    </p>
</main>
</body>
</html>
