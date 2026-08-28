<?php
require '../models/SQL_Video.php';

$rail_meta = [
    'brooding' => [
        'title' => 'Brooding',
        'desc'  => 'The foundation of champions begins here. Watch our early-stage care and development techniques.',
    ],
    'ranging' => [
        'title' => 'Ranging',
        'desc'  => 'Building natural strength and instinct through expansive ranging environments.',
    ],
    'training' => [
        'title' => 'Training',
        'desc'  => 'Sharpening instincts and building elite stamina for the ultimate test.',
    ],
];

$rails  = gf_video_all_by_category();
$shorts = $rails['shorts'] ?? [];

// The hero "Latest Highlight" player uses the single most recent video
// across brooding/ranging/training, if one is available.
$latest = null;
foreach (['training', 'ranging', 'brooding'] as $key) {
    if (!empty($rails[$key])) {
        $latest = $rails[$key][0];
        break;
    }
}
?>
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

    <!-- Latest Highlight -->
    <section class="pg-hero text-center">
        <div class="pg-hero-media">
            <img src="assets/images/rooster-hero.png" alt="Peterson Gamefarm conditioning">
        </div>
        <div class="container">
            <span class="gf-eyebrow" style="letter-spacing:.2em;">Latest Highlight</span>
            <h1 class="gf-heading display-5 my-4">THE ART OF <span style="color:var(--gf-red);">CONDITIONING</span></h1>

            <?php if ($latest): ?>
            <div class="gf-player" data-video-permalink="<?php echo htmlspecialchars($latest['permalink'] ?? ''); ?>" role="button" tabindex="0">
                <div class="gf-frame">
                    <?php if (!empty($latest['thumb'])): ?>
                        <img src="<?php echo htmlspecialchars($latest['thumb']); ?>" alt="">
                    <?php else: ?>
                        <i class="bi bi-camera-video"></i>
                    <?php endif; ?>
                </div>
                <div class="gf-player-play"><span><i class="bi bi-play-fill"></i></span></div>
                <div class="gf-player-info">
                    <div class="text-start">
                        <h3 class="h5"><?php echo htmlspecialchars($latest['title']); ?></h3>
                        <p><?php echo htmlspecialchars($latest['meta']); ?></p>
                    </div>
                    <?php if (!empty($latest['time'])): ?>
                        <span class="gf-player-badge"><?php echo htmlspecialchars($latest['time']); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <?php else: ?>
            <div class="gf-player">
                <div class="gf-frame"><i class="bi bi-camera-video"></i></div>
                <div class="gf-player-info">
                    <div class="text-start">
                        <h3 class="h5">New videos coming soon</h3>
                        <p>Check back shortly, or follow our Facebook Page for the latest.</p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Rails -->
    <?php $i = 0; foreach ($rail_meta as $key => $meta): ?>
    <section class="gf-section <?php echo $i % 2 === 0 ? 'gf-section-alt' : ''; ?>">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-3">
                <div>
                    <h2 class="gf-heading h1 mb-2"><?php echo htmlspecialchars($meta['title']); ?></h2>
                    <p class="text-light mb-0" style="opacity:.75; max-width:520px;"><?php echo htmlspecialchars($meta['desc']); ?></p>
                </div>
                <a href="https://www.facebook.com/" target="_blank" rel="noopener" class="gf-link-arrow">View All <i class="bi bi-arrow-right"></i></a>
            </div>

            <?php if (!empty($rails[$key])): ?>
            <div class="gf-rail">
                <?php foreach ($rails[$key] as $v): ?>
                <div class="gf-rail-item">
                    <div class="gf-video-thumb" data-video-permalink="<?php echo htmlspecialchars($v['permalink'] ?? ''); ?>" role="button" tabindex="0">
                        <div class="gf-frame">
                            <?php if (!empty($v['thumb'])): ?>
                                <img src="<?php echo htmlspecialchars($v['thumb']); ?>" alt="">
                            <?php else: ?>
                                <i class="bi bi-film"></i>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($v['time'])): ?>
                            <span class="gf-video-duration"><?php echo htmlspecialchars($v['time']); ?></span>
                        <?php endif; ?>
                        <div class="gf-video-play"><span><i class="bi bi-play-fill"></i></span></div>
                    </div>
                    <div class="gf-video-title"><?php echo htmlspecialchars($v['title']); ?></div>
                    <div class="gf-video-meta"><?php echo htmlspecialchars($v['meta']); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <p class="text-light" style="opacity:.5;">No videos tagged #<?php echo htmlspecialchars($key); ?> yet.</p>
            <?php endif; ?>
        </div>
    </section>
    <?php $i++; endforeach; ?>

    <!-- Shorts -->
    <section class="gf-section">
        <div class="container text-center">
            <h2 class="gf-heading h1 mb-3">SHORTS</h2>
            <hr class="gf-divider mx-auto mb-5">
        </div>
        <div class="container">
            <?php if (!empty($shorts)): ?>
            <div class="gf-rail">
                <?php foreach ($shorts as $s): ?>
                <div class="gf-rail-item-short">
                    <div class="gf-short-thumb" data-video-permalink="<?php echo htmlspecialchars($s['permalink'] ?? ''); ?>" role="button" tabindex="0">
                        <div class="gf-frame">
                            <?php if (!empty($s['thumb'])): ?>
                                <img src="<?php echo htmlspecialchars($s['thumb']); ?>" alt="">
                            <?php else: ?>
                                <i class="bi bi-play-circle"></i>
                            <?php endif; ?>
                        </div>
                        <div class="gf-short-overlay">
                            <h4><?php echo htmlspecialchars($s['title']); ?></h4>
                            <span><?php echo htmlspecialchars($s['meta']); ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <p class="text-light text-center" style="opacity:.5;">No shorts tagged #shorts yet.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Video lightbox: plays back via Facebook's official embed player -->
    <div id="gf-video-modal" class="gf-video-modal" aria-hidden="true">
        <div class="gf-video-modal-backdrop" data-close-modal></div>
        <div class="gf-video-modal-dialog">
            <button type="button" class="gf-video-modal-close" data-close-modal aria-label="Close video">&times;</button>
            <div class="gf-video-modal-frame">
                <iframe id="gf-video-modal-iframe" src="" title="Video player"
                        style="width:100%; height:100%; border:0;"
                        allow="autoplay; encrypted-media; picture-in-picture; web-share"
                        allowfullscreen></iframe>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle JS with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            var modal = document.getElementById('gf-video-modal');
            var iframe = document.getElementById('gf-video-modal-iframe');

            function openModal(permalink) {
                if (!permalink) return;
                var embedUrl = 'https://www.facebook.com/plugins/video.php?href='
                    + encodeURIComponent(permalink) + '&show_text=false&autoplay=true';
                iframe.src = embedUrl;
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
            }

            function closeModal() {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                iframe.src = '';
            }

            document.querySelectorAll('[data-video-permalink]').forEach(function (el) {
                el.addEventListener('click', function () {
                    openModal(el.getAttribute('data-video-permalink'));
                });
                el.addEventListener('keypress', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        openModal(el.getAttribute('data-video-permalink'));
                    }
                });
            });

            document.querySelectorAll('[data-close-modal]').forEach(function (el) {
                el.addEventListener('click', closeModal);
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeModal();
            });
        })();
    </script>
</body>
<footer>
    <?php require '../includes/footer.php'; ?>
</footer>
</html>
