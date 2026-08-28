<?php
session_start();
require '../../includes/admin-auth.php';

if (gf_admin_is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    if (gf_admin_attempt_login($password)) {
        header('Location: index.php');
        exit;
    }
    $error = ADMIN_PASSWORD_HASH === ''
        ? 'Admin login isn\'t configured yet (ADMIN_PASSWORD_HASH is not set).'
        : 'Incorrect password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login | Peterson Gamefarm</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Exa:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/pages.css">
    <link rel="icon" type="image" href="../assets/images/favicon.png">
</head>
<body style="background:#191919; min-height:100vh; display:flex; align-items:center; justify-content:center;">
    <div class="gf-panel" style="max-width:380px; width:100%;">
        <h3 class="h5 mb-4 text-white">Admin Login</h3>

        <?php if ($error): ?>
            <p style="color:var(--gf-red); font-size:.9rem;" class="mb-3"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label text-light" style="opacity:.8;">Password</label>
                <input type="password" name="password" class="form-control" required autofocus
                       style="background:#141414; border-color:rgba(255,255,255,.15); color:#fff;">
            </div>
            <button type="submit" class="gf-btn w-100 justify-content-center">Log In</button>
        </form>
    </div>
</body>
</html>
