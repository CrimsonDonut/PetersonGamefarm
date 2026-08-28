<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bloodlines | Peterson Gamefarm</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Exa:wght@100..900&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/pages.css">
    <link rel="icon" type="image" href="assets/images/favicon.png">
</head>
<body>
    <?php require '../includes/navbar.php'; ?>
    <?php require '../models/SQL_Bloodline.php'; ?>
    <?php $bloodlines = gf_bloodline_all_by_slug(); ?>

    <!-- Hero -->
    <section class="pg-hero pg-hero-sm">
        <div class="container">
            <div style="max-width:640px;">
                <h1 class="gf-heading display-5 mb-3">OUR <span style="color:var(--gf-red);">BLOODLINES</span></h1>
                <p class="text-light" style="opacity:.8; font-size:1.02rem;">
                    Examine the foundational sires that define our registry. Each profile represents generations of ruthless selection and proven dominance in the pit.
                </p>
            </div>
        </div>
    </section>

    <!-- Bloodlines Grid -->
    <section class="gf-section pt-0">
        <div class="container">
            <div class="row g-4">
                <?php foreach ($bloodlines as $slug => $bl): ?>
                <div class="col-md-6 col-lg-4">
                    <a href="bloodline-detail.php?slug=<?php echo urlencode($slug); ?>" class="text-decoration-none">
                        <div class="gf-card">
                            <div class="gf-frame">
                                <i class="bi bi-feather"></i>
                            </div>
                            <div class="gf-card-body">
                                <h3 class="h5"><?php echo htmlspecialchars($bl['name']); ?></h3>
                                <p><?php echo htmlspecialchars($bl['summary']); ?></p>
                                <div class="gf-card-foot">
                                    <span class="gf-tag"><?php echo htmlspecialchars($bl['generation']); ?></span>
                                    <i class="bi bi-arrow-right"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="gf-section pt-0">
        <div class="container">
            <div class="gf-cta d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
                <div style="max-width:560px;">
                    <h2 class="h3 mb-2">Secure Your Lineage</h2>
                    <p>Our reserves are strictly limited. Contact us directly to discuss availability and secure elite genetics for your yard.</p>
                </div>
                <a href="https://facebook.com/peterson.gf.2025" target="_blank" rel="noopener" class="gf-btn flex-shrink-0">Inquire Availability <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- Bootstrap Bundle JS with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
<footer>
    <?php require '../includes/footer.php'; ?>
</footer>
</html>
