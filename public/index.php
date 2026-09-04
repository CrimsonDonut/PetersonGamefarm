<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peterson Gamefarm</title>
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
    <?php $featured = gf_bloodline_featured(3); ?>
    

<!-- Radial Background -->
<div id="hero-section" class="py-5 position-relative"> <!-- Added position-relative -->
    <div class="container py-4">
        <div class="row align-items-center">
            
        <!-- Left side text column -->
        <div class="col-lg-6 text-start text-white pe-lg-4">
            <!-- Main Heading -->
            <h1 class="display-4 fw-bold text-uppercase mb-0">Dominant</h1>
            <h1 class="display-4 fw-bold text-uppercase text-danger mb-4">Fowls</h1>

            <!-- Subtitle / Main Description -->
            <p class="hero-desc text-light opacity-75 mb-3">
                Peterson Gamefarm breeds elite, battle-tested fighting cocks and supplies top-tier conditioning vitamins to keep your fowl in peak health.
            </p>

            <!-- Breeding Philosophy -->
            <div class="mb-3">
                <p class="hero-desc text-light opacity-75 mb-0">
                    <strong class="text-white">Breeding Philosophy</strong> Uncompromised genetic selection. We pair strictly proven bloodlines to produce fast, power-packed, and intelligent gamefowl built to win.
                </p>
            </div>

            <!-- Why Choose Us? List -->
            <div class="mb-4">
                <strong class="text-white d-block mb-2">Why Choose Us?</strong>
                <ul class="list-unstyled hero-list ps-1 mb-0 opacity-75 text-light">
                    <li class="mb-1"><span class="me-2">•</span><strong>Proven Bloodlines:</strong> Bred for power, speed, and gameness.</li>
                    <li class="mb-1"><span class="me-2">•</span><strong>Essential Vitamins:</strong> Quality supplements for stamina and immunity.</li>
                    <li class="mb-1"><span class="me-2">•</span><strong>Peak Condition:</strong> Range-raised for ultimate endurance and athletic vigor.</li>
                </ul>
            </div>

            <!-- Facebook Social Link -->
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="https://facebook.com/peterson.gf.2025" target="_blank" class="d-flex align-items-center gap-2 text-decoration-none text-white small">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="#1877F2" viewBox="0 0 16 16">
                        <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0 0 3.604 0 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/>
                    </svg>
                    <span class="fw-semibold">/peterson.gf.2025</span>
                </a>
                <span class="small text-light opacity-50">Peterson Gamefarm</span>
            </div>

 
        </div>

        </div>
    </div>

    <!-- MOVED OUTSIDE THE GRID ROW: Directly pinned to the hero container -->
    <img src="assets/images/rooster-hero.png" alt="Dominant Gamefowl" class="hero-rooster-img">
</div>


    
    <?php if (!empty($featured)): ?>
    <section class="gf-section">
        <div class="container">
            <div class="mb-5">
                <h2 class="gf-heading h1">FEATURED <span style="color:var(--gf-red);">BLOODLINES</span></h2>
                <p class="text-light mt-3" style="opacity:.75; max-width:640px;">
                    Examine the foundational sires that define our registry. Each profile represents generations of ruthless selection and proven dominance.
                </p>
            </div>

            <div class="row g-4">
                <?php foreach ($featured as $bl): ?>
                <div class="col-md-6 col-lg-4">
                    <a href="bloodline-detail.php?slug=<?php echo urlencode($bl['slug']); ?>" class="text-decoration-none">
                        <div class="gf-card">
                            <div class="gf-frame">
                                <?php if (!empty($bl['image_url'])): ?>
                                    <img src="<?php echo htmlspecialchars($bl['image_url']); ?>" alt="<?php echo htmlspecialchars($bl['name']); ?>">
                                <?php else: ?>
                                    <i class="bi bi-feather"></i>
                                <?php endif; ?>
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
    <?php endif; ?>

    <div class="container my-5">
        
    </div>

    <!-- Bootstrap Bundle JS with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
<footer>
    <?php require '../includes/footer.php'; ?>
    </footer>
</html>
