<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | Peterson Gamefarm</title>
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

    <!-- Hero -->
    <section class="pg-hero">
        <div class="pg-hero-media">
            <img src="assets/images/rooster-hero.png" alt="Peterson Gamefarm rooster">
        </div>
        <div class="container text-center">
            <h1 class="gf-heading display-4 mb-4">FORGED IN <span style="color:var(--gf-red);">LEGACY</span></h1>
            <p class="mx-auto text-light" style="max-width:700px; opacity:.85; font-size:1.05rem;">
                Peterson Gamefarm isn't just a breeding ground; it's a crucible where genetics, discipline, and uncompromising standards converge to produce undisputed champions.
            </p>
        </div>
    </section>

    <!-- Our Foundation -->
    <section class="gf-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5 order-2 order-lg-1">
                    <span class="gf-eyebrow">Our Story</span>
                    <h2 class="gf-heading h1 mt-2 mb-3">OUR <span style="color:var(--gf-red);">FOUNDATION</span></h2>
                    <hr class="gf-divider my-3">
                    <p class="text-light" style="opacity:.8;">
                        The genesis of Peterson Gamefarm is rooted in a singular, obsessive pursuit: structural and genetic perfection. We recognized early on that true dominance isn't accidental; it's engineered.
                    </p>
                    <p class="text-light" style="opacity:.8;">
                        Our journey began with sourcing foundational stock not just from reputable breeders, but from legendary bloodlines proven in the most unforgiving arenas worldwide. We sought out the rare, the resilient, and the truly elite.
                    </p>
                </div>
                <div class="col-lg-7 order-1 order-lg-2">
                    <div class="gf-frame" style="height:420px;">
                        <img src="assets/images/placeholder_about.jpg" alt="">
                        <div class="gf-frame-caption">
                            <span class="cap-label">Facility Overview</span>
                            <span class="cap-title">The Breeding Grounds</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- The Method -->
    <section class="gf-section gf-section-alt">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="gf-heading h1">THE <span style="color:var(--gf-red);">METHOD</span></h2>
                <p class="text-light mx-auto mt-3" style="opacity:.75; max-width:600px;">
                    Ruthless selection. Proprietary blending. Unmatched conditioning.
                </p>
            </div>

            <div class="row g-4">
                <!-- Global Sourcing (large photo card) -->
                <div class="col-md-8">
                    <div class="gf-bento gf-bento-photo">
                        <div class="gf-bento-media"><img src="assets/images/placeholder_about2.jpg" alt=""></div>
                        <div class="gf-bento-content">
                            <h3 class="h4">Global Sourcing</h3>
                            <p class="text-light mb-0" style="opacity:.8; max-width:420px;">We bypass the commercial market, working directly with master breeders to acquire pure, unadulterated genetics that serve as our architectural base.</p>
                        </div>
                    </div>
                </div>
                <!-- Peak Condition -->
                <div class="col-md-4">
                    <div class="gf-bento gf-bento-photo">
                        <div class="gf-bento-media"><img src="assets/images/placeholder_about3.jpg" alt=""></div>
                        <div class="gf-bento-content">
                            <h3 class="h6">Peak Condition</h3>
                            <p class="text-light mb-0" style="opacity:.8;">Range-raised for athletic vigor, supplemented with elite vitamins for unmatched stamina.</p>
                        </div>
                    </div>
                </div>
                <!-- Proprietary Lines -->
                <div class="col-md-4">
                    <div class="gf-bento gf-bento-photo">
                        <div class="gf-bento-media"><img src="assets/images/placeholder_about4.jpg" alt=""></div>
                        <div class="gf-bento-content">
                            <h3 class="h6">Proprietary Lines</h3>
                            <p class="text-light mb-0" style="opacity:.8;">Decades of data-driven breeding to lock in speed, power, and cutting precision.</p>
                        </div>
                    </div>
                </div>
                <!-- Ruthless Selection (large card) -->
                <div class="col-md-8">
                    <div class="gf-bento d-flex flex-column justify-content-center" style="background-color:var(--gf-surface-high);">
                        <h3 class="h4">Ruthless Selection</h3>
                        <p class="mb-4" style="max-width:480px;">Only the most dominant performers advance. Our culling process is unsentimental and scientifically rigorous, ensuring that only true champions propagate the Peterson name.</p>
                        <a href="bloodlines.php" class="gf-link-arrow">View Bloodlines <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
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
