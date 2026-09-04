<?php
require '../models/SQL_Bloodline.php';

$slug = isset($_GET['slug']) ? $_GET['slug'] : '';
$bl = $slug !== '' ? gf_bloodline_find_by_slug($slug) : null;

if ($bl === null) {
    $all = gf_bloodline_all_by_slug();
    $fallbackSlug = array_key_first($all);
    $bl = $fallbackSlug !== null ? gf_bloodline_find_by_slug($fallbackSlug) : null;
}

if ($bl === null) {
    // No bloodlines in the database yet (or DB unreachable) — show a
    // minimal placeholder instead of a fatal error.
    $bl = [
        'name' => 'No Bloodlines Yet', 'generation' => '', 'intro' => 'Check back soon.',
        'source' => '', 'primary_traits' => '', 'base_cross' => '', 'status' => '',
        'story' => [], 'traits' => [],
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($bl['name']); ?> | Peterson Gamefarm</title>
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
    <section class="pg-hero pg-hero-sm">
        <div class="pg-hero-media">
            <img src="<?php echo htmlspecialchars($bl['image_url'] ?? '' ?: 'assets/images/rooster-hero.png'); ?>" alt="<?php echo htmlspecialchars($bl['name']); ?>">
        </div>
        <div class="container">
            <div style="max-width:640px;">
                <span class="gf-eyebrow"><?php echo htmlspecialchars($bl['generation']); ?></span>
                <h1 class="gf-heading display-4 mt-2 mb-3"><?php echo htmlspecialchars($bl['name']); ?></h1>
                <p class="text-light mb-4" style="opacity:.8;"><?php echo htmlspecialchars($bl['intro']); ?></p>
                <a href="#traits" class="gf-btn">View Lineage</a>
            </div>
        </div>
    </section>

    <!-- Story & Foundation -->
    <section class="gf-section">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-7">
                    <h2 class="gf-heading h1 mb-4">THE <span style="color:var(--gf-red);">STORY</span></h2>
                    <?php foreach ($bl['story'] as $para): ?>
                        <p class="text-light mb-4" style="opacity:.8;"><?php echo htmlspecialchars($para); ?></p>
                    <?php endforeach; ?>

                    <div class="gf-frame mt-4" style="height:280px;">
                        <i class="bi bi-building"></i>
                        <div class="gf-frame-caption">
                            <span class="cap-label">Facility Overview</span>
                            <span class="cap-title">The Breeding Grounds</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="gf-panel">
                        <h3 class="h5">The Foundation</h3>
                        <dl>
                            <dt>Source</dt>
                            <dd><?php echo htmlspecialchars($bl['source']); ?></dd>

                            <dt>Primary Traits</dt>
                            <dd><?php echo htmlspecialchars($bl['primary_traits']); ?></dd>

                            <dt>Base Cross</dt>
                            <dd><?php echo htmlspecialchars($bl['base_cross']); ?></dd>

                            <dt class="text-white-50">Lineage Status</dt>
                            <dd class="mb-0"><span class="gf-status-dot"></span><?php echo htmlspecialchars($bl['status']); ?></dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Performance Traits -->
    <section class="gf-section gf-section-alt" id="traits">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="gf-heading h1">PERFORMANCE <span style="color:var(--gf-red);">TRAITS</span></h2>
                <p class="text-light mx-auto mt-3" style="opacity:.75; max-width:640px;">
                    Engineered for dominance. The defining characteristics that make the <?php echo htmlspecialchars($bl['name']); ?> a formidable bloodline.
                </p>
            </div>
            <div class="row g-4">
                <?php foreach ($bl['traits'] as $trait): ?>
                <div class="col-md-4">
                    <div class="gf-trait">
                        <div class="gf-icon-circle"><i class="bi <?php echo htmlspecialchars($trait['icon']); ?>"></i></div>
                        <h3><?php echo htmlspecialchars($trait['title']); ?></h3>
                        <p><?php echo htmlspecialchars($trait['desc']); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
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
