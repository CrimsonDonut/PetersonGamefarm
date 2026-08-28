<?php
session_start();
require '../../includes/admin-auth.php';
gf_admin_require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin | Peterson Gamefarm</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Exa:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/pages.css">
    <link rel="icon" type="image" href="../assets/images/favicon.png">
</head>
<body style="background:#191919;">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">
            <h1 class="gf-heading h2 text-white mb-0">Admin Dashboard</h1>
            <form method="post" action="bloodlines.php">
                <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(gf_csrf_token()); ?>">
                <input type="hidden" name="action" value="logout">
                <button type="submit" class="gf-btn" style="background:transparent; border:1px solid rgba(255,255,255,.3);">Log Out</button>
            </form>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <a href="bloodlines.php" class="text-decoration-none">
                    <div class="gf-panel h-100">
                        <div class="gf-bento-icon"><i class="bi bi-feather"></i></div>
                        <h3 class="h5 text-white">Manage Bloodlines</h3>
                        <p style="opacity:.65; color:#fff;" class="mb-0">Add, edit, or remove bloodlines, their story, and performance traits.</p>
                    </div>
                </a>
            </div>
            <div class="col-md-6">
                <a href="videos.php" class="text-decoration-none">
                    <div class="gf-panel h-100">
                        <div class="gf-bento-icon"><i class="bi bi-camera-video-fill"></i></div>
                        <h3 class="h5 text-white">Manage Videos</h3>
                        <p style="opacity:.65; color:#fff;" class="mb-0">Add or remove Facebook videos, sorted by category.</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
