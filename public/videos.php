<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Videos &amp; Training | Peterson Gamefarm</title>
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

    <?php
    // Data for the three horizontal training rails
    $rails = [
        [
            'title' => 'Brooding',
            'desc'  => 'The foundation of champions begins here. Watch our early-stage care and development techniques.',
            'videos' => [
                ['title' => 'Optimizing Heat and Humidity for Early Growth', 'meta' => 'Week 1 Protocols', 'time' => '04:20'],
                ['title' => 'Nutritional Foundations: Formulating the Starter Mix', 'meta' => 'Nutrition Series', 'time' => '06:15'],
                ['title' => 'Space and Biosecurity in the Brooder', 'meta' => 'Facility Management', 'time' => '03:45'],
            ],
        ],
        [
            'title' => 'Ranging',
            'desc'  => 'Building natural strength and instinct through expansive ranging environments.',
            'videos' => [
                ['title' => 'The Importance of Terrain: Developing Leg Strength', 'meta' => 'Physical Development', 'time' => '08:30'],
                ['title' => 'Monitoring Pecking Order in the Open Range', 'meta' => 'Behavioral Studies', 'time' => '05:45'],
                ['title' => 'Shelter and Protection: Managing the Elements', 'meta' => 'Facility Management', 'time' => '04:10'],
            ],
        ],
        [
            'title' => 'Training',
            'desc'  => 'Sharpening instincts and building elite stamina for the ultimate test.',
            'videos' => [
                ['title' => 'Controlled Sparring: Assessing Speed and Accuracy', 'meta' => 'Evaluation Phase', 'time' => '10:05'],
                ['title' => 'Fly Pen Exercises for Core and Wing Strength', 'meta' => 'Strength &amp; Conditioning', 'time' => '07:20'],
                ['title' => 'The Final Week: Pointing the Bird for Peak Performance', 'meta' => 'Advanced Protocols', 'time' => '15:45'],
            ],
        ],
    ];

    $shorts = [
        ['title' => 'Lightning Fast Strikes', 'meta' => '1.2M Views'],
        ['title' => 'Kelso Bloodline Focus', 'meta' => '850K Views'],
        ['title' => 'Secret Supplement Mix', 'meta' => '420K Views'],
        ['title' => 'King of the Range', 'meta' => '2.1M Views'],
    ];
    ?>

    <!-- Latest Highlight -->
    <section class="pg-hero text-center">
        <div class="pg-hero-media">
            <img src="assets/images/rooster-hero.png" alt="Peterson Gamefarm conditioning">
        </div>
        <div class="container">
            <span class="gf-eyebrow" style="letter-spacing:.2em;">Latest Highlight</span>
            <h1 class="gf-heading display-5 my-4">THE ART OF <span style="color:var(--gf-red);">CONDITIONING</span></h1>

            <div class="gf-player">
                <div class="gf-frame"><i class="bi bi-camera-video"></i></div>
                <div class="gf-player-play"><span><i class="bi bi-play-fill"></i></span></div>
                <div class="gf-player-info">
                    <div class="text-start">
                        <h3 class="h5">Preparing for the Season</h3>
                        <p>An inside look at our rigorous conditioning protocols designed for peak athletic performance and stamina.</p>
                    </div>
                    <span class="gf-player-badge">12:45</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Rails -->
    <?php foreach ($rails as $i => $rail): ?>
    <section class="gf-section <?php echo $i % 2 === 0 ? 'gf-section-alt' : ''; ?>">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-3">
                <div>
                    <h2 class="gf-heading h1 mb-2"><?php echo htmlspecialchars($rail['title']); ?></h2>
                    <p class="text-light mb-0" style="opacity:.75; max-width:520px;"><?php echo htmlspecialchars($rail['desc']); ?></p>
                </div>
                <a href="#" class="gf-link-arrow">View All <i class="bi bi-arrow-right"></i></a>
            </div>

            <div class="gf-rail">
                <?php foreach ($rail['videos'] as $v): ?>
                <div class="gf-rail-item">
                    <div class="gf-video-thumb">
                        <div class="gf-frame"><i class="bi bi-film"></i></div>
                        <span class="gf-video-duration"><?php echo htmlspecialchars($v['time']); ?></span>
                        <div class="gf-video-play"><span><i class="bi bi-play-fill"></i></span></div>
                    </div>
                    <div class="gf-video-title"><?php echo htmlspecialchars($v['title']); ?></div>
                    <div class="gf-video-meta"><?php echo $v['meta']; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endforeach; ?>

    <!-- Shorts -->
    <section class="gf-section">
        <div class="container text-center">
            <h2 class="gf-heading h1 mb-3">SHORTS</h2>
            <hr class="gf-divider mx-auto mb-5">
        </div>
        <div class="container">
            <div class="gf-rail">
                <?php foreach ($shorts as $s): ?>
                <div class="gf-rail-item-short">
                    <div class="gf-short-thumb">
                        <div class="gf-frame"><i class="bi bi-play-circle"></i></div>
                        <div class="gf-short-overlay">
                            <h4><?php echo htmlspecialchars($s['title']); ?></h4>
                            <span><?php echo htmlspecialchars($s['meta']); ?></span>
                        </div>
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
